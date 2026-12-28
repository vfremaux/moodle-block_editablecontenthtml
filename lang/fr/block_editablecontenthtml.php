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

// Capabilities.
$string['editablecontenthtml:addinstance'] = 'Ajouter un bloc "Html Editable"';
$string['editablecontenthtml:editcontent'] = 'Changer le contenu';
$string['editablecontenthtml:myaddinstance'] = 'Ajouter un bloc "Html Editable" à Ma page';

// Privacy
$string['privacy:metadata'] = 'Le bloc Contenu HTML Editable ne détient directement aucune donnée relative aux utilisateurs.';

$string['blockname'] = 'Bloc HTML Editable';
$string['pluginname'] = 'Bloc HTML Editable';
$string['pluginname_help'] = 'Pour afficher du contenu modifiable sur le cours (selon capacités utilisateur). ';
$string['editablecontenthtml'] = 'Bloc HTML Editable';
$string['configtitle'] = 'Titre';
$string['configcontent'] = 'Contenu';
$string['configlockcontent'] = 'Verrouiller le contenu';
$string['leaveblanktohide'] = 'Laisser vide pour cacher';
$string['editcontent'] = 'Editer le contenu';
$string['contentislocked'] = 'Désolé, mais le contenu de ce bloc est verouillé. Il n\'est pas possible de le modifier actuellment.';
$string['newhtmlblock'] = 'Nouveau bloc HTML éditable';
$string['errorbadblockinstance'] = 'Instance de bloc invalide';
