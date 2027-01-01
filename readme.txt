This very simple block is a clone of the HTML block that allows some third party to change content
if allowed by a capability.

This block is usefull for course 'templating' when primary authors need to setup place holders for
late editing.

Users allowed will be able to change content even if they have no access to course editing mode. 

Full course authors may "lock" the content at any time by configuration (thus needing editing mode), so editable 
HTML block behaves as an usual HMTL block.

=============== 2025011400 (X.X.0001) :

Coding style: the PSR12 operator spacing rules are now disabled at the top of the PHP files, as string concatenations are
written without spaces. No functional change.
Coding style: the header docblock of the PHP files is now followed by a single blank line.
Coding style: useless MOODLE_INTERNAL checks are removed from the PHP files that only declare a class.
Coding style: MOODLE_INTERNAL checks are added or moved before the first instruction of the included PHP files.

=============== 2025011400 (X.X.0002) :

Security: the block configuration is now decoded with unserialize_object(), so that no other class than stdClass can be
instantiated from the stored data.

=============== 2025011400 (X.X.0003) :

Coding style: phpcs and phpmd fixes (docblocks, short arrays, language strings order, unused variables...). No
functional change.

=============== 2025011400 (X.X.0004) :

Coding style: multi-line calls, class braces, control structures and switch cases now follow the PSR12 rules. No
functional change.
