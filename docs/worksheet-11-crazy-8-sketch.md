# Worksheet 11 - Crazy 8 and Sketch

**Project:** Google Drive Android, identifying the correct version of a long-named file
**Basis:** UXR-01 to UXR-05 in Worksheet 8, the Nara journey in Worksheet 7, and exploratory public-source findings in [`../research/user-research.md`](../research/user-research.md).

## Problem and activity

Nara needs to find a requested worksheet among files whose names share a long prefix. In a portrait list, the suffix containing "Draft", "Final", or a revision number may not be visible. The design activity is to help a user distinguish versions before opening one.

## Eight alternatives

| # | Idea | Strength | Trade-off |
|---|---|---|---|
| 1 | Wrap the filename to two lines in each list row. | Keeps the folder context and reveals more characters at a glance. | Rows become taller; the suffix may still fall beyond line two. |
| 2 | Use middle ellipsis, preserving the beginning and the version suffix. | Makes a distinguishing suffix visible while keeping rows compact. | Middle words disappear and the rule may be unfamiliar. |
| 3 | Open a detail sheet from a row action and show the full filename. | Gives a readable full name before opening the document. | Requires one extra deliberate action. |
| 4 | Expand a row on tap to reveal its complete name. | Keeps the user in the list and avoids a separate page. | Expansion can move neighboring rows and complicate scanning. |
| 5 | Detect and display a separate version chip, such as "Revisi 02". | Makes the key marker easy to scan. | Automatic parsing can mislabel arbitrary filename patterns. |
| 6 | Add a comfortable/dense list setting. | Lets users trade visible filename detail for list density. | Adds a preference and requires a clear default. |
| 7 | Group files with a shared title and show their versions underneath. | Helps compare related versions as a set. | Grouping can alter folder order and hide unrelated context. |
| 8 | Add a side preview with file identity and metadata. | Helps confirm a candidate without losing list position. | Uses screen space, especially on a phone. |

## Selected direction

Combine ideas 1 and 3: wrap long filenames in the list and provide a detail preview that shows the complete name, version marker, modified date, and location before the user opens a simulated document. Keep search/filter state when returning. A density preference and suffix-preserving middle ellipsis remain future alternatives; they are not represented as proven improvements.

## Low-fidelity sketch

```text
+----------------------------------------------------+
| Drive                         [ Search files... ]  |
+------------------+---------------------------------+
| My Drive         | My Drive > Classes > UX         |
| Shared           |                                 |
| Recent           | Find the requested version      |
| Starred          | Search: Worksheet 8             |
|                  |                                 |
|                  | PDF  Long prefix...Revisi-01.pdf|
|                  |      Modified 18 Dec            |
|                  | PDF  Long prefix...Revisi-02.pdf|
|                  |      Modified 19 Dec            |
|                  |                                 |
|                  |       [ Full-name preview ]     |
|                  |       Full filename             |
|                  |       Version / date / folder   |
|                  |       [Back]       [Open file]  |
+------------------+---------------------------------+
```

The implemented prototype uses wrapped full names and a modal detail preview. The sketch is a design artifact, not a screenshot of the official Google Drive app.
