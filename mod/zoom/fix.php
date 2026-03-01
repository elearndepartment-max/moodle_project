<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require_once(dirname(dirname(dirname(__FILE__))) . '/config.php');
require_once(dirname(__FILE__) . '/lib.php');
require_once(dirname(__FILE__) . '/locallib.php');
require_once(dirname(__FILE__) . '/../../lib/accesslib.php');
require_once(dirname(__FILE__) . '/../../lib/moodlelib.php');


require_login();
global $service;
$service = zoom_webservice();



$action = required_param('action', PARAM_RAW);
switch ($action) {
    case 'meeting_report':
        meeting_report();
        break;
    case 'get_meetings':
        get_meetings();
        break;
    default:
        die('Action Not Found');
        break;
}

function get_meetings(){
    global $service;
    $starttime = strtotime('-30 days');
    $start = gmdate('Y-m-d', $starttime) . 'T' . gmdate('H:i:s', $starttime) . 'Z';
    $endtime = time();
    $end = gmdate('Y-m-d', $endtime) . 'T' . gmdate('H:i:s', $endtime) . 'Z';
    $allmeetings=$service->get_meetings($start,$end);
    $allwebinars=$service->get_webinars($start,$end);
    echo "<pre>";var_dump($allmeetings);
    echo "<pre>";var_dump($allwebinars);
    echo "<br>file:".__File__ ."<br>line:".__Line__."<br>class:".__Class__; die;

}

function meeting_report()
{
    global $DB;
    $cm_id = required_param('cmid', PARAM_INT);
    $cm = get_coursemodule_from_id('zoom', $cm_id, 0, false, MUST_EXIST);
    $course = $DB->get_record('course', ['id' => $cm->course], '*', MUST_EXIST);
    $zoom = $DB->get_record('zoom', ['id' => $cm->instance], '*', MUST_EXIST);
    $meetinginstances = $DB->get_records('zoom_meeting_details', ['zoomid' => $zoom->id]);
    foreach ($meetinginstances as $meetinginstance) {
        $meeting = new \stdClass();
        $meeting->meeting_id = $meetinginstance->meeting_id;
        $meeting->uuid = $meetinginstance->uuid;

        process_meeting_reports($meeting);
    }
    die;
}


function process_meeting_reports($meeting)
{
    global $DB, $service;


    // If meeting doesn't exist in the zoom database, the instance is
    // deleted, and we don't need reports for these.
    if (!($zoomrecord = $DB->get_record('zoom',
        ['meeting_id' => $meeting->meeting_id], '*', IGNORE_MULTIPLE))) {
        mtrace('Meeting does not exist locally; skipping');
        //return true;
    }

    $meeting->zoomid = $zoomrecord->id;

    // Insert or update meeting details.
    if (!($DB->record_exists('zoom_meeting_details', ['uuid' => $meeting->uuid]))) {
        echo "<pre>";var_dump("Inserting zoom_meeting_details" . "<br> \n");
        echo "<br>file:".__File__ ."<br>line:".__Line__."<br>class:".__Class__; die;
    } else {
        // Details entry already exists, so update it.
        $debugmsg .= "Updating zoom_meeting_details" . "<br> \n";
        $detailsid = $DB->get_field('zoom_meeting_details', 'id', ['uuid' => $meeting->uuid]);
        $meeting->id = $detailsid;
        //$DB->update_record('zoom_meeting_details', $meeting);
    }
    try {
        $participants = $service->get_meeting_participants($meeting->uuid, $zoomrecord->webinar);

        


    } catch (\zoom_not_found_exception $e) {
        mtrace(sprintf('Warning: Cannot find meeting %s|%s; skipping',
            $meeting->meeting_id, $meeting->uuid));
        return true;    // Not really a show stopping error.
    } catch (\zoom_api_retry_failed_exception $e) {
        mtrace($e->response . ': ' . $e->zoomerrorcode);
        return false;
    } catch (\zoom_api_limit_exception $e) {
        mtrace($e->response . ': ' . $e->zoomerrorcode);
        return false;
    }
    $now = time();
    
    // Only get recordings for this meeting if its recurring or already finished.

    if ($zoomrecord->recurring || $now > (intval($zoomrecord->start_time) + intval($zoomrecord->duration))) {
        // Get all existing recordings for this meeting.
        $recordings = zoom_get_meeting_recordings($zoomrecord->id);
        // Fetch all recordings for this meeting.
        $zoomrecordingpairlist = $service->get_recording_url_list($zoomrecord->meeting_id);
        if (!empty($zoomrecordingpairlist)) {
            foreach ($zoomrecordingpairlist as $recordingstarttime => $zoomrecordingpair) {
                // The video recording and audio only recordings are grouped together by their recording start timestamp.
                foreach ($zoomrecordingpair as $zoomrecordinginfo) {
                    if (isset($recordings[trim($zoomrecordinginfo->recordingid)])) {
                        $debugmsg.='Recording id: ' . $zoomrecordinginfo->recordingid . ' exist(s)...skipping';
                        continue;
                    }

                    $rec = new \stdClass();
                    $rec->zoomid = $zoomrecord->id;
                    $rec->meetinguuid = trim($zoomrecordinginfo->meetinguuid);
                    $rec->zoomrecordingid = trim($zoomrecordinginfo->recordingid);
                    $rec->name = trim($zoomrecord->name) . ' (' . trim($zoomrecordinginfo->recordingtype) . ')';
                    $rec->externalurl = $zoomrecordinginfo->url;
                    $rec->passcode = trim($zoomrecordinginfo->passcode);
                    $rec->recordingtype = trim($zoomrecordinginfo->recordingtype);
                    $rec->recordingstart = $recordingstarttime;
                    $rec->showrecording = $zoomrecord->recordings_visible_default;
                    $rec->timecreated = $now;
                    $rec->timemodified = $now;
                    $rec->id = $DB->insert_record('zoom_meeting_recordings', $rec);
                    $debugmsg.='Recording id: ' . $zoomrecordinginfo->recordingid . ' (' . $zoomrecordinginfo->recordingtype .
                        ') added to the database';
                }
            }
        }
    }
    
    try {
        $records = $service->get_meeting_recording_report($meeting->uuid, $zoomrecord->webinar);
        
        

    } catch (\zoom_not_found_exception $ex) {
        mtrace(sprintf('Warning: Cannot find meeting %s|%s; skipping', $meeting->meeting_id, $meeting->uuid));
        return true;    // Not really a show stopping error.
    }
    // Now try to insert recordings, first drop any records for given
    // meeting and then add. There is no unique key that we can use for
    // knowing what users existed before.
    try {
        $transaction = $DB->start_delegated_transaction();
        $count = $DB->count_records('zoom_meeting_sw_recordings', ['detailsid' => $detailsid]);
        if (!empty($count)) {
            $debugmsg .= sprintf('Dropping previous records of %d recordings', $count);
            $debugmsg .= "<br> \n";
            $DB->delete_records('zoom_meeting_sw_recordings', ['detailsid' => $detailsid]);
        }

        $recording = array();
        foreach ($records->recording_files as $record_files) {
            if ($record_files->file_type == 'MP4') {
                $recording = array(
                    "meeting_id" => $meeting->meeting_id,
                    "play_url" => $record_files->play_url,
                    "download_url" => $record_files->download_url,
                    "detailsid" => $detailsid
                );
                $recordid = $DB->insert_record('zoom_meeting_sw_recordings', $recording, true);
                $debugmsg .= "Inserted recordings record " . $recordid;
                $debugmsg .= "<br> \n";
            }
        }
        $transaction->allow_commit();
    } catch (\dml_exception $exception) {
        $transaction->rollback($exception);
        mtrace('ERROR: Cannot insert zoom_meeting_recordings: ' .
            $exception->getMessage());
        return false;
    }
    echo "<pre>";var_dump($debugmsg);
    echo "<br>file:".__File__ ."<br>line:".__Line__."<br>class:".__Class__; die;
    
    


    list($names, $emails) = get_enrollments($zoomrecord->course);

    $debugmsg .= sprintf('Processing %d participants', count($participants));
    $debugmsg .= "<br> \n";

    // Now try to insert participants, first drop any records for given
    // meeting and then add. There is no unique key that we can use for
    // knowing what users existed before.
    try {
        $transaction = $DB->start_delegated_transaction();

        $count = $DB->count_records('zoom_meeting_participants', ['detailsid' => $detailsid]);
        if (!empty($count)) {
            $debugmsg .= sprintf('Dropping previous records of %d participants', $count);
            $debugmsg .= "<br> \n";
            $DB->delete_records('zoom_meeting_participants', ['detailsid' => $detailsid]);
        }

        foreach ($participants as $rawparticipant) {
            $debugmsg .= sprintf('Working on %s (user_id: %d, uuid: %s)',
                $rawparticipant->name, $rawparticipant->user_id, $rawparticipant->id);
            $debugmsg .= "<br> \n";
            $participant = format_participant($rawparticipant, $detailsid, $names, $emails);
            $recordid = $DB->insert_record('zoom_meeting_participants', $participant, true);
            $debugmsg .= 'Inserted participant record ' . $recordid;
            $debugmsg .= "<br> \n";
        }

        $transaction->allow_commit();
    } catch (\dml_exception $exception) {
        $transaction->rollback($exception);
        mtrace('ERROR: Cannot insert zoom_meeting_participants: ' .
            $exception->getMessage());
        return false;
    }

    // Now try to insert polls, first drop any records for given
    // meeting and then add. There is no unique key that we can use for
    // knowing what users existed before.
    try {
        $transaction = $DB->start_delegated_transaction();

        $count = $DB->count_records('zoom_meeting_sw_polls', ['detailsid' => $detailsid]);
        if (!empty($count)) {
            $debugmsg .= sprintf('Dropping previous records of %d polls', $count);
            $debugmsg .= "<br> \n";
            $DB->delete_records('zoom_meeting_polls', ['detailsid' => $detailsid]);
        }

        $poll = array();

        foreach ($polls->questions as $userAnswers) {
            foreach ($userAnswers->question_details as $answer) {
                $poll = array(
                    "meeting_id" => $meeting->meeting_id,
                    "username" => $userAnswers->name,
                    "question" => $answer->question,
                    "answer" => $answer->answer,
                    "detailsid" => $detailsid
                );
                $recordid = $DB->insert_record('zoom_meeting_sw_polls', $poll, true);
                $debugmsg .= "Inserted poll record " . $recordid;
                $debugmsg .= "<br> \n";
            }
        }
        $transaction->allow_commit();
    } catch (\dml_exception $exception) {
        $transaction->rollback($exception);
        mtrace('ERROR: Cannot insert zoom_meeting_sw_polls: ' .
            $exception->getMessage());
        return false;
    }

    // Now try to insert recordings, first drop any records for given
    // meeting and then add. There is no unique key that we can use for
    // knowing what users existed before.
    try {
        $transaction = $DB->start_delegated_transaction();
        $count = $DB->count_records('zoom_meeting_sw_recordings', ['detailsid' => $detailsid]);
        if (!empty($count)) {
            $debugmsg .= sprintf('Dropping previous records of %d recordings', $count);
            $debugmsg .= "<br> \n";
            $DB->delete_records('zoom_meeting_sw_recordings', ['detailsid' => $detailsid]);
        }

        $recording = array();
        foreach ($records->recording_files as $record_files) {
            if ($record_files->file_type == 'MP4') {
                $recording = array(
                    "meeting_id" => $meeting->meeting_id,
                    "play_url" => $record_files->play_url,
                    "download_url" => $record_files->download_url,
                    "detailsid" => $detailsid
                );
                $recordid = $DB->insert_record('zoom_meeting_sw_recordings', $recording, true);
                $debugmsg .= "Inserted recordings record " . $recordid;
                $debugmsg .= "<br> \n";
            }
        }
        $transaction->allow_commit();
    } catch (\dml_exception $exception) {
        $transaction->rollback($exception);
        mtrace('ERROR: Cannot insert zoom_meeting_recordings: ' .
            $exception->getMessage());
        return false;
    }

    $debugmsg .= "Finished updating meeting report";
    $debugmsg .= "<br> \n";
    echo "<pre>";
    var_dump($debugmsg);
    echo "<br>file:" . __File__ . "<br>line:" . __Line__ . "<br>class:" . __Class__;
    die;

    return true;
}
function get_enrollments($courseid) {
    // Loop through each user to generate name->uids mapping.
    $coursecontext = \context_course::instance($courseid);
    $enrolled = get_enrolled_users($coursecontext);
    $names = [];
    $emails = [];
    foreach ($enrolled as $user) {
        $name = strtoupper(fullname($user));
        $names[$user->id] = $name;
        $emails[$user->id] = strtoupper(zoom_get_api_identifier($user));
    }

    return [$names, $emails];
}

function format_participant($participant, $detailsid, $names, $emails)
{
    global $DB;
    $moodleuser = null;
    $moodleuserid = null;
    $name = null;

    // Cleanup the name. For some reason # gets into the name instead of a comma.
    $participant->name = str_replace('#', ',', $participant->name);

    // Try to see if we successfully queried for this user and found a Moodle id before.
    if (!empty($participant->id)) {
        // Sometimes uuid is blank from Zoom.
        $participantmatches = $DB->get_records('zoom_meeting_participants',
            ['uuid' => $participant->id], null, 'id, userid, name');

        if (!empty($participantmatches)) {
            // Found some previous matches. Find first one with userid set.
            foreach ($participantmatches as $participantmatch) {
                if (!empty($participantmatch->userid)) {
                    $moodleuserid = $participantmatch->userid;
                    $name = $participantmatch->name;
                    break;
                }
            }
        }
    }

    // Did not find a previous match.
    if (empty($moodleuserid)) {
        if (!empty($participant->user_email) && ($moodleuserid =
                array_search(strtoupper($participant->user_email), $emails))) {
            // Found email from list of enrolled users.
            $name = $names[$moodleuserid];
        } else if (!empty($participant->name) && ($moodleuserid =
                array_search(strtoupper($participant->name), $names))) {
            // Found name from list of enrolled users.
            $name = $names[$moodleuserid];
        } else if (!empty($participant->user_email) &&
            ($moodleuser = $DB->get_record('user',
                ['email' => $participant->user_email, 'deleted' => 0, 'suspended' => 0], '*', IGNORE_MULTIPLE))) {
            // This is the case where someone attends the meeting, but is not enrolled in the class.
            $moodleuserid = $moodleuser->id;
            $name = strtoupper(fullname($moodleuser));
        } else if (!empty($participant->name) && ($moodleuserid =
                match_name($participant->name, $names))) {
            // Found name by using fuzzy text search.
            $name = $names[$moodleuserid];
        } else {
            // Did not find any matches, so use what is given by Zoom.
            $name = $participant->name;
            $moodleuserid = null;
        }
    }

    if ($participant->user_email == '') {
        $participant->user_email = null;
    }

    if ($participant->id == '') {
        $participant->id = null;
    }

    return [
        'name' => $name,
        'userid' => $moodleuserid,
        'detailsid' => $detailsid,
        'zoomuserid' => $participant->user_id,
        'uuid' => $participant->id,
        'user_email' => $participant->user_email,
        'join_time' => strtotime($participant->join_time),
        'leave_time' => strtotime($participant->leave_time),
        'duration' => $participant->duration,
    ];
}

function match_name($nametomatch, $rosternames)
{
    if (count($rosternames) < 3) {
        return false;
    }

    $nametomatch = strtoupper($nametomatch);
    $similartextscores = [];
    $levenshteinscores = [];
    foreach ($rosternames as $name) {
        similar_text($nametomatch, $name, $percentage);
        if ($percentage > 60) {
            $similartextscores[$name] = $percentage;
            $levenshteinscores[$name] = levenshtein($nametomatch, $name);
        }
    }

    // If we did not find any quality matches, then return false.
    if (empty($similartextscores)) {
        return false;
    }

    // Simlar text has better matches with higher numbers.
    arsort($similartextscores);
    reset($similartextscores);  // Make sure key gets first element.
    $stmatch = key($similartextscores);

    // Levenshtein has better matches with lower numbers.
    asort($levenshteinscores);
    reset($levenshteinscores);  // Make sure key gets first element.
    $lmatch = key($levenshteinscores);

    // If both matches, then we can be rather sure that it is the same user.
    if ($stmatch == $lmatch) {
        $moodleuserid = array_search($stmatch, $rosternames);
        return $moodleuserid;
    } else {
        return false;
    }
}



