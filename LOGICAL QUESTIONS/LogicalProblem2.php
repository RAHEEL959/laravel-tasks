<?php

/**
 * Group Anagrams
 * Approach: HashMap with sorted-character key
 * - Sorting a word's characters produces an identical key for all its anagrams
 * - Group words by that key, then return the groups
 * Time: O(n * k log k) | Space: O(n * k)  — n = words, k = max word length
 */
function groupAnagrams(array $words): array {
    $groups = [];

    foreach ($words as $word) {
        $key = str_split($word);
        sort($key);
        $groups[implode('', $key)][] = $word;
    }

    return array_values($groups);
}

// Tests
$tests = [
    [
        "input"    => ["eat", "tea", "tan", "ate", "nat", "bat"],
        "expected" => [["eat","tea","ate"], ["tan","nat"], ["bat"]],
    ],
    [
        "input"    => [""],
        "expected" => [[""]],
    ],
    [
        "input"    => ["a"],
        "expected" => [["a"]],
    ],
    [
        "input"    => ["listen", "silent", "enlist", "inlets", "google"],
        "expected" => [["listen", "silent", "enlist", "inlets"], ["google"]],


    ],
    [
        "input"    => ["abc", "bca", "cab", "xyz", "zyx", "hello"],
        "expected" => [["abc", "bca", "cab"], ["xyz", "zyx"], ["hello"]],
    ],
  
];

foreach ($tests as $i => $test) {
    $result = groupAnagrams($test["input"]);

    // Normalize both for order-insensitive comparison
    $normalize = function(array $groups): array {
        $flat = [];
        foreach ($groups as $group) {
            sort($group);
            $flat[] = implode(',', $group);
        }
        sort($flat);
        return $flat;
    };

    $status = $normalize($result) === $normalize($test["expected"]) ? "PASS" : "FAIL";
    echo "[$status] Test " . ($i + 1) . "\n";
    echo "  Input:    [\"" . implode('", "', $test["input"]) . "\"]\n";
    echo "  Output:   " . json_encode($result) . "\n\n";
}
