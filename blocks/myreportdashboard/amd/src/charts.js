// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Chart rendering helpers for My Report Dashboard.
 *
 * @module     block_myreportdashboard/charts
 * @copyright  2025 Your Name
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

define(['block_myreportdashboard/vendor/chart.umd.min'], function () {
    const Chart = window.Chart;

    const palette = [
        '#3F7D6A',
        '#C2A36B',
        '#4A0F1E',
        '#9A895D',
        '#033333',
        '#4A8A7B',
    ];

    const buildDataset = (payload) => ({
        data: payload.data || [],
        backgroundColor: palette,
        borderColor: palette[0],
        borderWidth: 2,
        fill: false,
    });

    const buildConfig = (payload) => {
        let type = payload.type || 'bar';
        let config = {
            type: type,
            data: {
                labels: payload.labels || [],
                datasets: [buildDataset(payload)],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: type === 'pie' || type === 'gauge',
                    },
                },
            },
        };

        if (type === 'column') {
            config.type = 'bar';
            config.options.indexAxis = 'x';
        }

        if (type === 'bar') {
            config.options.indexAxis = 'y';
        }

        if (type === 'gauge') {
            config.type = 'doughnut';
            config.options.rotation = -90;
            config.options.circumference = 180;
            config.options.cutout = '70%';
        }

        return config;
    };

    /**
     * Render a chart for the given payload.
     *
     * @param {HTMLCanvasElement} canvas Canvas element.
     * @param {Object} payload Chart payload.
     * @returns {Chart}
     */
    const render = (canvas, payload) => {
        if (canvas._myreportchart) {
            canvas._myreportchart.destroy();
        }
        const config = buildConfig(payload);
        const chart = new Chart(canvas.getContext('2d'), config);
        canvas._myreportchart = chart;
        return chart;
    };

    return {render};
});
