# Logical Questions — PHP Solutions

Two classic algorithm problems solved in PHP with an emphasis on efficiency and clarity.

---

## Requirements

- PHP 7.4 or higher
- No external dependencies or frameworks needed

---

## Setup & Running



 Run either solution directly with PHP:**
```bash
php LogicalProblem1.php
php LogicalProblem2.php
```

Each file is self-contained and includes its own test cases that print PASS/FAIL results to the terminal.

---

## Problem 1 — Longest Substring Without Repeating Characters

**File:** `LogicalProblem1.php`

**Goal:** Given a string, return the length of the longest substring that contains no repeated characters.

```
Input:  "abcabcbb"
Output: 3  ("abc")
```

### Approach: Sliding Window + HashMap

A window is defined by two pointers, `$left` and `$right`, both starting at index 0.

- `$right` expands the window one character at a time.
- A HashMap (`$lastSeen`) stores each character's most recent index.
- When a duplicate character is found **inside the current window**, `$left` jumps to one position past that character's last seen index, effectively shrinking the window to remove the duplicate.
- After each step, the current window size (`$right - $left + 1`) is compared against `$maxLen`.

This avoids re-scanning characters, achieving a single pass through the string.

| Complexity | Value |
|------------|-------|
| Time       | O(n)  |
| Space      | O(min(n, charset)) |

---

## Problem 2 — Group Anagrams

**File:** `LogicalProblem2.php`

**Goal:** Given an array of strings, group words that are anagrams of each other.

```
Input:  ["eat", "tea", "tan", "ate", "nat", "bat"]
Output: [["eat","tea","ate"], ["tan","nat"], ["bat"]]
```

### Approach: HashMap with Sorted-Character Key

Two words are anagrams if and only if their characters, when sorted, produce the same string.

- For each word, split it into characters, sort them, and rejoin into a key (e.g. `"eat"` → `"aet"`).
- Use that key to group words in a HashMap.
- Return all grouped values.

The order of groups and the order of words within each group does not affect correctness.

| Complexity      | Value           |
|-----------------|-----------------|
| Time            | O(n · k log k)  |
| Space           | O(n · k)        |

> n = number of words, k = maximum word length

---

## Project Structure

```
LOGICAL QUESTIONS/
├── LogicalProblem1.php   # Longest Substring Without Repeating Characters
├── LogicalProblem2.php   # Group Anagrams
└── README.md             # This file
```
