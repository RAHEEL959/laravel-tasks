<?php

/**
 * Longest Substring Without Repeating Characters
 * Approach: Sliding Window + HashMap
 * - Expand window by moving right pointer
 * - When duplicate found, shrink window by jumping left pointer past the previous occurrence
 * - Track max window length throughout
 * Time: O(n) | Space: O(min(n, charset))
 */
function lengthOfLongestSubstring(string $s): int {
    $lastSeen = [];
    $maxLen   = 0;
    $left     = 0;

    for ($right = 0; $right < strlen($s); $right++) {
        $char = $s[$right];

        // If char was seen inside current window, shrink window from left
        if (isset($lastSeen[$char]) && $lastSeen[$char] >= $left) {
            $left = $lastSeen[$char] + 1;
        }

        $lastSeen[$char] = $right;
        $maxLen = max($maxLen, $right - $left + 1);
    }

    return $maxLen;
}

// Tests
$tests = [
    ["abcabcbb", 3],  
    ["bbbbb",    1],  
    ["pwwkew",   3],  
    ["",         0],  
    ["abcdef",   6],  
];

foreach ($tests as [$input, $expected]) {
    $result = lengthOfLongestSubstring($input);
    $status = $result === $expected ? "PASS" : "FAIL";
    echo "[$status] Input: \"$input\" => $result (expected: $expected)\n";
}
