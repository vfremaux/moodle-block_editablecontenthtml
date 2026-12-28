<?php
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
 * Form for editing HTML block instances.
 *
 * @package    block_editablecontenthtml
 * @category   blocks
 * @copyright  2012 Valery Fremaux (http://www.ethnoinformatique.fr)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

// Abusive PSR12 rule : adds useless spaces in string concatenation.
// phpcs:disable PSR12.Operators.OperatorSpacing.NoSpaceBefore
// phpcs:disable PSR12.Operators.OperatorSpacing.NoSpaceAfter

$string['editablecontenthtml:addinstance'] = 'Can add an instance';
$string['editablecontenthtml:myaddinstance'] = 'Can add an instance to My Page';
$string['editablecontenthtml:editcontent'] = 'Can change content';

// Privacy
$string['privacy:metadata'] = 'The Editable Content HTML block does not directly store any personal data about any user.';

$string['blockname'] = 'Editable HTML Block';
$string['pluginname'] = 'Editable HTML Block';
$string['pluginname_help'] = 'A block that prints content that can be modified by users having adequate capabilities in course.';
$string['editablecontenthtml'] = 'Editable HTML Block';
$string['configtitle'] = 'Title';
$string['configcontent'] = 'Content';
$string['configlockcontent'] = 'Lock content';
$string['leaveblanktohide'] = 'leave blanck to hide';
$string['editcontent'] = 'Edit content';
$string['contentislocked'] = 'Sorry, but the configuration of this block has locked the content. You cannot change it any more.';
$string['newhtmlblock'] = 'New editable HTML Block';
$string['errorbadblockinstance'] = 'Bad block instance ID';