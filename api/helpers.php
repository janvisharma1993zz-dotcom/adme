<?php
function time_ago($datetime)
{
    try {
        $tz = new DateTimeZone('Asia/Kolkata');

        // Message time
        $msgTime = new DateTime($datetime, $tz);

        // Current time (same timezone)
        $now = new DateTime('now', $tz);

        $time = $now->getTimestamp() - $msgTime->getTimestamp();

        if ($time < 0) {
            return "just now";
        }

        if ($time < 5) {
            return "just now";
        }

        if ($time < 60) {
            return $time . " sec ago";
        }

        if ($time < 3600) {
            return floor($time / 60) . " min ago";
        }

        if ($time < 86400) {
            return floor($time / 3600) . " hr ago";
        }

        return $msgTime->format("d M Y H:i");

    } catch (Exception $e) {
        return "";
    }
}
