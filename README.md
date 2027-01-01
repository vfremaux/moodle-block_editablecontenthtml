Versions
========

Moodle 1.9 as branch MOODLE_19_STABLE

Moodle >= 2.2 as branch master

Prior versions of Moodle 2 unsupported

moodle-block_editablecontenthtml
================================

A simple HTML block variant that allows non editing roles to edit content based on a dedicated capability.

This block provides a mean to let some non editing roles (i.e., manipulating activities) to edit some 
content in a course block addressed to students. 

This serves when using a course template policy that provides to non editing trainers academic 
pre-written contents where some parts should be contextualized. 

A single capability (block/editablecontenthtml:editcontent) drives which role an edit or not. Editing
roles will anyway have the capability of editing passing through the usual block paramters edition
form. 

Those super-editors might lock the ocntent, thus avoiding sub-editors to change it any more.

2025011400 (X.X.0001) : Coding style: the PSR12 operator spacing rules are now disabled at the top of the PHP files, as string concatenations are
written without spaces. No functional change.
Coding style: the header docblock of the PHP files is now followed by a single blank line.
Coding style: useless MOODLE_INTERNAL checks are removed from the PHP files that only declare a class.
Coding style: MOODLE_INTERNAL checks are added or moved before the first instruction of the included PHP files.

2025011400 (X.X.0002) : Security: the block configuration is now decoded with unserialize_object(), so that no other class than stdClass can be
instantiated from the stored data.

2025011400 (X.X.0003) : Coding style: phpcs and phpmd fixes (docblocks, short arrays, language strings order, unused
variables...). No functional change.

2025011400 (X.X.0004) : Coding style: multi-line calls, class braces, control structures and switch cases now follow the
PSR12 rules. No functional change.
