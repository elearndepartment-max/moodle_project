<?php
namespace local_analyticsplus\local;

defined('MOODLE_INTERNAL') || die();

final class config {

    private static function geti(string $key, int $default): int {
        $v = get_config('local_analyticsplus', $key);
        if ($v === false || $v === null || $v === '') return $default;
        return (int)$v;
    }

    private static function gets(string $key, string $default): string {
        $v = get_config('local_analyticsplus', $key);
        if ($v === false || $v === null || $v === '') return $default;
        return (string)$v;
    }

    public static function session_timeout_sec(): int {
        return self::geti('session_timeout_min', 15) * 60;
    }

    public static function max_gap_count_sec(): int {
        return max(0, self::geti('max_gap_count_sec', 300));
    }

    public static function log_lag_sec(): int {
        return max(0, self::geti('log_lag_sec', 180));
    }

    public static function risk_high_min(): int {
        return self::geti('risk_high_min', 70);
    }

    public static function risk_medium_min(): int {
        return self::geti('risk_medium_min', 40);
    }

    public static function pass_percent(): int {
        return self::geti('pass_percent', 60);
    }

    public static function default_cooldown_hours(): int {
        return self::geti('default_cooldown_hours', 24);
    }

    // Weights
    public static function w_recency(): int { return self::geti('w_recency', 25); }
    public static function w_engagement(): int { return self::geti('w_engagement', 20); }
    public static function w_progress(): int { return self::geti('w_progress', 25); }
    public static function w_performance(): int { return self::geti('w_performance', 20); }
    public static function w_discipline(): int { return self::geti('w_discipline', 10); }

    // Engagement thresholds
    public static function eng_active7_low_sec(): int { return self::geti('eng_active7_low_sec', 600); }
    public static function eng_events7_low(): int { return self::geti('eng_events7_low', 20); }

    public static function scope_mode(): string {
        return self::gets('scope_mode', 'teacheronly');
    }
    public static function intervention_window_days(): int {
    return max(1, self::geti('intervention_window_days', 7));
}
    public static function late_window_days(): int {
        return max(1, self::geti('late_window_days', 14));
    }

    public static function late_medium_threshold(): int {
        return max(0, self::geti('late_medium_threshold', 1));
    }

    public static function late_high_threshold(): int {
        return max(0, self::geti('late_high_threshold', 3));
    }
public static function summary_lookback_days(): int {
    return max(1, self::geti('summary_lookback_days', 90));
}

public static function summary_max_interventions(): int {
    return max(100, self::geti('summary_max_interventions', 1000));
}
public static function notify_email_enabled(): bool {
    return (bool)self::geti('notify_email_enabled', 1);
}
public static function notify_telegram_enabled(): bool {
    return (bool)self::geti('notify_telegram_enabled', 0);
}
public static function telegram_bot_token(): string {
    return (string)get_config('local_analyticsplus', 'telegram_bot_token');
}
public static function telegram_chatid_profilefield(): string {
    $v = get_config('local_analyticsplus', 'telegram_chatid_profilefield');
    return $v ? (string)$v : 'telegram_chatid';
}
public static function message_template(): string {
    $v = get_config('local_analyticsplus', 'message_template');
    return $v ? (string)$v : "Hello {firstname},\n\nCourse: {coursename}\n\n{body}\n\nRegards,\n{teachername}";
}
public static function notify_batch_size(): int { return max(1, self::geti('notify_batch_size', 50)); }
public static function notify_max_attempts(): int { return max(1, self::geti('notify_max_attempts', 5)); }
public static function notify_retry_base_sec(): int { return max(30, self::geti('notify_retry_base_sec', 300)); }
public static function telegram_updates_poll_sec(): int { return max(60, self::geti('telegram_updates_poll_sec', 300)); }

}
