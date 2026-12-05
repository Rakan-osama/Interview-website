<?php

return [
    '0-16' => static function (array $lesson): array {
        $lesson['examVersion'] = 7;
        $lesson['questions'][5]['title'] = 'Catch a public parameter rename';
        $lesson['questions'][5]['prompt'] = 'Give the expected result for three calls after the repair: exportReport(format: "csv", includeTotals: true), exportReport("csv", true), and exportReport(format: "json"). Which of the two CSV calls would catch a future rename of $format?';

        return $lesson;
    },
];
