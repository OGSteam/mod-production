<?php

/***************************************************************************
 *	filename	: production.php
 *	package		: Mod Production
 *	version		: 1.4a
 *	desc.			: Calcul de la production minière
 *	Authors		: Kal Nightmare & Scaler - http://ogsteam.fr
 *	created		: 10:30 08/11/2007
 *	modified	: 10:34 05/09/2009 
 ***************************************************************************/

if (!defined('IN_SPYOGAME')) die("Hacking attempt");

require_once("views/page_header.php");
$start = 101;
$player_id = (int)$user_data['player_id'];
$user_empire = player_get_empire($player_id);
$owned_buildings = array_filter(
	$user_empire['building'],
	static fn(array $object): bool => ($object['type'] ?? null) === 'planet'
);
$planet_object_ids = array_keys($owned_buildings);
$planet_id_by_slot = [];
$user_building = [];
foreach ($planet_object_ids as $offset => $object_id) {
	$slot = $start + $offset;
	$planet_id_by_slot[$slot] = (int)$object_id;
	$user_building[$slot] = $owned_buildings[$object_id];
	$user_building[$slot]['planet_name'] = $owned_buildings[$object_id]['name'];
}
$nb_planete_reel = count($planet_object_ids);
$nb_planet = $start + $nb_planete_reel - 1;
$composer = json_decode(file_get_contents(__DIR__ . '/composer.json'), true);
$mod_version = $composer['extra']['ogspy']['version'];
$forum_link = "http://ogsteam.fr/";
$creator_name = "<a href=mailto:jojolam44@hotmail.com>Jojo.lam44</a> &copy; 2006<br />";
$modifier_name1 = "<a href=mailto:kalnightmare@free.fr>Kal Nightmare</a> &copy;2006";
$modifier_name2 = "<a href=mailto:gon.freecks@gmail.com>Scaler</a> &copy; 2007";
$modifier_name3 = "<a>Shad</a> &copy; 2011";
$updator_name = "<a>Pitch314</a> &copy; 2015";

// Récupération des chaines de langue
require_once("mod/production/lang/lang_fr.php");
//if (file_exists("mod/production/lang/lang_".$server_config['language'].".php")) require_once("mod/production/lang/lang_".$server_config['language'].".php");
//if (file_exists("mod/production/lang/lang_".$user_data['user_language'].".php")) require("mod/production/lang/lang_".$user_data['user_language'].".php");

// Détection de la class
//$class_collect = ($user_data['user_class'] == 'COL') ? '1' : '0';
//echo "<input type='hidden' id='class_collect' value='" . $class_collect . "'/>";

/*** Enregistrement des données  ***/
if (isset($_POST['s_save']) || isset($_POST['techno_energie'])) {
	//Planètes
	for ($i = $start; $i <= $nb_planet; $i++) {
		if (isset($_POST['planete' . $i])) {
			if ($_POST['planete' . $i] == 1) {
				if (isset($_POST['SS' . $i]) && isset($_POST['M' . $i]) && isset($_POST['C' . $i]) && isset($_POST['D' . $i]) && isset($_POST['SoP' . $i]) && isset($_POST['FR' . $i]) && isset($_POST['FO' . $i])) {
					if (is_numeric($_POST['SS' . $i]) && is_numeric($_POST['M' . $i]) && is_numeric($_POST['C' . $i]) && is_numeric($_POST['D' . $i]) && is_numeric($_POST['SoP' . $i]) && is_numeric($_POST['FR' . $i]) && is_numeric($_POST['FO' . $i])) {
						$object_id = $planet_id_by_slot[$i];
						$request = "UPDATE " . TABLE_GAME_ASTRO_OBJECT_BUILDING . " building"
							. " INNER JOIN " . TABLE_USER_BUILDING . " object ON object.`id` = building.`astro_object_id`"
							. " SET building.`Sat` = " . (int)$_POST['SS' . $i];
						$request .= ", M = " . $_POST['M' . $i] . ", C = " . $_POST['C' . $i] . ", D = " . $_POST['D' . $i];
						$request .= ", CES = " . $_POST['SoP' . $i] . ", CEF = " . $_POST['FR' . $i] . ", `FOR` = " . $_POST['FO' . $i];
						$request .= " WHERE object.`player_id` = " . $player_id . " AND object.`id` = " . $object_id;
						$db->sql_query($request);
					}
				}
				if (isset($_POST['rap_SS' . $i]) && isset($_POST['rap_M' . $i]) && isset($_POST['rap_C' . $i]) && isset($_POST['rap_D' . $i]) && isset($_POST['rap_SoP' . $i]) && isset($_POST['rap_FR' . $i]) && isset($_POST['rap_FO' . $i])) {
					if (is_numeric($_POST['rap_SS' . $i]) && is_numeric($_POST['rap_M' . $i]) && is_numeric($_POST['rap_C' . $i]) && is_numeric($_POST['rap_D' . $i]) && is_numeric($_POST['rap_SoP' . $i]) && is_numeric($_POST['rap_FR' . $i]) && is_numeric($_POST['rap_FO' . $i])) {
						$object_id = $planet_id_by_slot[$i];
						$request = "UPDATE " . TABLE_GAME_ASTRO_OBJECT_BUILDING . " building"
							. " INNER JOIN " . TABLE_USER_BUILDING . " object ON object.`id` = building.`astro_object_id`"
							. " SET building.`Sat_percentage` = " . (int)$_POST['rap_SS' . $i];
						$request .= ", M_percentage = " . $_POST['rap_M' . $i] . ", C_Percentage = " . $_POST['rap_C' . $i] . ", D_percentage = " . $_POST['rap_D' . $i];
						$request .= ", CES_percentage = " . $_POST['rap_SoP' . $i] . ", CEF_percentage = " . $_POST['rap_FR' . $i] . ", FOR_percentage = " . $_POST['rap_FO' . $i];
						$request .= " WHERE object.`player_id` = " . $player_id . " AND object.`id` = " . $object_id;
						$db->sql_query($request);
					}
				}
			}
		}
	}
	// Technologie
	if (isset($_POST['techno_energie']) && isset($_POST['techno_plasma'])) {
		if (is_numeric($_POST['techno_energie']) && is_numeric($_POST['techno_plasma'])) {
			$request  = "UPDATE " . TABLE_USER_TECHNOLOGY . " SET NRJ = " . $_POST['techno_energie'];
			$request .= ", Plasma = " . $_POST['techno_plasma'];
			$request .= " WHERE user_id = " . $user_data["user_id"];
			$db->sql_query($request);
		}
	}
	//officier
	if (isset($_POST['c_off_full']) && $_POST['c_off_full'] == 'on') {
		$request = "UPDATE " . TABLE_USER . " SET off_commandant='1', off_amiral='1', off_geologue='1', off_ingenieur='1', off_technocrate='1'";
		$request .= " WHERE user_id = " . $user_data["user_id"];
		//Mise à jour $user_data car non passage par index.php pour renouveler le tampon
		$user_data['off_commandant'] = $user_data['off_amiral']   = 1;
		$user_data['off_ingenieur']  = $user_data['off_geologue'] = 1;
		$user_data['off_technocrate'] = 1;
		$db->sql_query($request);
	} else {
		$ingenieur = $geologue = 0;
		$user_data['off_ingenieur'] = $user_data['off_geologue'] = 0;
		if (isset($_POST['c_off_ingenieur']) && $_POST['c_off_ingenieur'] == 'on') {
			$ingenieur = 1;
			$user_data['off_ingenieur'] = 1;
		}
		if (isset($_POST['c_off_geologue'])  && $_POST['c_off_geologue']  == 'on') {
			$geologue = 1;
			$user_data['off_geologue'] = 1;
		}
		$request = "UPDATE " . TABLE_USER . " SET off_geologue='" . $geologue . "',";
		$request .= " off_ingenieur='" . $ingenieur . "'";
		$request .= " WHERE user_id = " . $user_data["user_id"];
		$db->sql_query($request);
	}
	// Classe collecteur
	if (isset($_POST['c_class_collect']) && $_POST['c_class_collect'] == 'on') {
		$class_collect = 1;
		$user_data["user_class"] = "COL";
		$request = "UPDATE " . TABLE_USER . " SET user_class='COL'";
		$request .= " WHERE user_id = " . $user_data["user_id"];
		$db->sql_query($request);
	}

	if (isset($_POST['c_class_collect']) && $_POST['c_class_collect'] == 'off') {
		$class_collect = 0;
		$user_data["user_class"] = "none";
		$request = "UPDATE " . TABLE_USER . " SET user_class='COL'";
		$request .= " WHERE user_id = " . $user_data["user_id"];
		$db->sql_query($request);
	}

	//////////////////Manque gestion booster
}
/*** Fin enregistrement des données  ***/

/*** Récupération des données  ***/
$bati = array('', 'M', 'C', 'D', 'SoP', 'FR', 'SS', 'FO');

if ($user_empire["technology"]) $user_technology = $user_empire["technology"];
else $user_technology = '0';

// Pourcentages
$planet = array("planet_id" => "", "M_percentage" => 0, "C_percentage" => 0, "D_percentage" => 0, "CES_percentage" => 100, "CEF_percentage" => 100, "Sat_percentage" => 100, "FOR_percentage" => 100);
$quet = $db->sql_query("SELECT object.`id` AS planet_id, building.`M_percentage`,"
	. " building.`C_Percentage` AS C_percentage, building.`D_percentage`, building.`CES_percentage`,"
	. " building.`CEF_percentage`, building.`Sat_percentage`, building.`FOR_percentage`"
	. " FROM " . TABLE_USER_BUILDING . " object"
	. " INNER JOIN " . TABLE_GAME_ASTRO_OBJECT_BUILDING . " building ON building.`astro_object_id` = object.`id`"
	. " WHERE object.`player_id` = " . $player_id . " AND object.`type` = 'planet' ORDER BY object.`id`");
$user_percentage = array_fill($start, $nb_planet, $planet);
$slot_by_planet_id = array_flip($planet_id_by_slot);
while ($row = $db->sql_fetch_assoc($quet)) {
	$arr = $row;
	unset($arr["planet_id"]);
	if (isset($slot_by_planet_id[$row['planet_id']])) {
		$user_percentage[$slot_by_planet_id[$row['planet_id']]] = $arr;
	}
}
// ajout infos pour gestion js ...
$officier = $user_data['off_commandant'] + $user_data['off_amiral'] + $user_data['off_ingenieur']
	+ $user_data['off_geologue'] + $user_data['off_technocrate'];
$off_full = ($officier == 5) ? '1' : '0';

$class_collect = ($user_data['user_class'] == 'COL') ? '1' : '0';
echo "<input type='hidden' id='vitesse_uni' size='2' maxlength='5' value='" . $server_config['speed_uni'] . "'/>";
echo "<input type='hidden' id='off_ingenieur' value='" . $user_data["off_ingenieur"] . "'/>";
echo "<input type='hidden' id='off_geologue' value='" . $user_data["off_geologue"] . "'/>";
echo "<input type='hidden' id='off_full' value='" . $off_full . "'/>";
echo "<input type='hidden' id='class_collect' value='" . $class_collect . "'/>";

$vitesse = $server_config['speed_uni'];
//Binu : Correction calcul du nombre de cases utilisées
for ($i = $start; $i <= $nb_planet; $i++) {
	$binu_fields_used[$i] = $user_building[$i]['M'] + $user_building[$i]['C'] + $user_building[$i]['D'] + $user_building[$i]['CES'] + $user_building[$i]['CEF'] + $user_building[$i]['UdR'] + $user_building[$i]['UdN'] + $user_building[$i]['CSp'] + $user_building[$i]['HM'] + $user_building[$i]['HC'] + $user_building[$i]['HD'] + $user_building[$i]['Lab'] + $user_building[$i]['Ter'] + $user_building[$i]['DdR'] + $user_building[$i]['Silo'] + $user_building[$i]['BaLu'] + $user_building[$i]['Pha'] + $user_building[$i]['PoSa'];
}
//Fin correction

?>
<script type="text/javascript" src="js/ogame_formula.js"></script>
<!-- DEBUT DU SCRIPT -->
<script type="text/javascript">
	var nb_planet = <?php echo $nb_planet; ?>;
	var start = <?php echo $start; ?>;
	var batimentsOGSpy = new Array();
	var ressource = 2;
	<?php
	for ($i = $start; $i <= $nb_planet; $i++) {
		if ($user_building[$i]['planet_name'] != '') {
			$Planete[$i] = 1;
			echo "batimentsOGSpy[" . $i . "] = new Array('" .
				$user_building[$i]['planet_name'] . "','" .
				$user_building[$i]['M'] . "','" .
				$user_building[$i]['C'] . "','" .
				$user_building[$i]['D'] . "','" .
				$user_building[$i]['CES'] . "','" .
				$user_building[$i]['CEF'] . "','" .
				$user_building[$i]['Sat'] . "','" .
				$user_building[$i]['FOR'] . "','" .
				$user_building[$i]['temperature_max'] . "','" .
				$user_percentage[$i]['M_percentage'] . "','" .
				$user_percentage[$i]['C_percentage'] . "','" .
				$user_percentage[$i]['D_percentage'] . "','" .
				$user_percentage[$i]['CES_percentage'] . "','" .
				$user_percentage[$i]['CEF_percentage'] . "','" .
				$user_percentage[$i]['Sat_percentage'] . "','" .
				$user_percentage[$i]['FOR_percentage'] . "','" .
				$user_building[$i]['coordinates'] . "',1);\n";
		} else {
			$Planete[$i] = 0;
			echo "batimentsOGSpy[" . $i . "] = new Array('','','','','','','','','','','','','','','','',0);\n";
		}
	}
	echo "vitesse = " . $vitesse . ";\n";
	?>
	bati = new Array('', 'M', 'C', 'D', 'SoP', 'FR', 'SS', 'FO');

	function chargement() {

		temp = new Array('', 9, 10, 11, 12, 13, 14, 15, 16);
		for (i = start; i <= nb_planet; i++) {
			for (b = 1; b <= 7; b++) {
				document.getElementById(bati[b] + i).value = batimentsOGSpy[i][b];
				document.getElementById('rap_' + bati[b] + i).value = batimentsOGSpy[i][temp[b]];
			}
			document.getElementById('global' + (i - 100)).checked = true;
		}
		<?php
		echo "\tdocument.getElementById('techno_energie').value = " . $user_technology['NRJ'] . ";\n";
		echo "\tdocument.getElementById('techno_plasma').value = " . $user_technology['Plasma'] . ";\n";
		echo "\tdocument.getElementById('c_off_ingenieur').checked = ";
		if ($user_data['off_ingenieur'] == 1) echo "true;\n";
		else echo "false;\n";
		echo "\tdocument.getElementById('c_off_geologue').checked = ";
		if ($user_data['off_geologue'] == 1) echo "true;\n";
		else echo "false;\n";
		echo "\tdocument.getElementById('c_off_full').checked = ";
		if ($off_full == 1) echo "true;\n";
		else echo "false;\n";
		echo "\tdocument.getElementById('c_class_collect').checked = ";
		if ($user_data['user_class'] == "COL") echo "true;\n";
		else echo "false;\n";
		?>
		verif_donnee();
	}

	function add(bat, plan, inc) {
		if (bat == 8) {
			document.getElementById('techno_energie').value = parseFloat(document.getElementById('techno_energie').value) + inc;
		} else {
			if (bat == 9) {
				document.getElementById('techno_plasma').value = parseFloat(document.getElementById('techno_plasma').value) + inc;
			} else {
				document.getElementById(bati[bat] + plan).value = parseFloat(document.getElementById(bati[bat] + plan).value) + inc;
			}
		}
		verif_donnee();
	}

	function selection(sel) {
		if (sel == 0) sel = false;
		else sel = true;
		for (i = 1; i <= nb_planet - start + 1; i++) document.getElementById('global' + i).checked = sel;
		verif_donnee();
	}

	function verif_donnee(envoye) {
		global = new Array();

		global[0] = 0;
		for (i = start; i <= nb_planet; i++) {
			global[i - 100] = 1;
		}
		for (i = start; i <= nb_planet; i++) {
			j = i - 100;
			for (b = 1; b <= 7; b++) {
				if ((isNaN(parseFloat(document.getElementById(bati[b] + i).value))) || parseFloat(document.getElementById(bati[b] + i).value) < 0) document.getElementById(bati[b] + i).value = batimentsOGSpy[i][b];
			}
		}
		if ((isNaN(parseFloat(document.getElementById('techno_energie').value))) || parseFloat(document.getElementById('techno_energie').value) < 0) document.getElementById('techno_energie').value = technologieNRJ;
		if ((isNaN(parseFloat(document.getElementById('techno_plasma').value))) || parseFloat(document.getElementById('techno_plasma').value) < 0) document.getElementById('techno_plasma').value = technologiePlasma;


		document.getElementById('off_full').value = 0;
		document.getElementById('off_geologue').value = 0;
		document.getElementById('off_ingenieur').value = 0;
		if (document.getElementById('c_off_full').checked) {
			document.getElementById('c_off_geologue').checked = true;
			document.getElementById('c_off_ingenieur').checked = true;
			document.getElementById('off_full').value = 1;
			document.getElementById('off_geologue').value = 1;
			document.getElementById('off_ingenieur').value = 1;
		} else {
			if (document.getElementById('c_off_ingenieur').checked) {
				document.getElementById('off_ingenieur').value = 1;
			}
			if (document.getElementById('c_off_geologue').checked) {
				document.getElementById('off_geologue').value = 1;
			}
		}
		document.getElementById('class_collect').value = 0;
		if (document.getElementById('c_class_collect').checked) {
			document.getElementById('class_collect').value = 1;
		}

		if (envoye == 1) {
			document.getElementById('s_save').value = 1;
			document.forms.Save.submit();
		} else recup_donnee();
	}

	function recup_donnee() {
		donnee = new Array;

		for (b = 1; b <= 7; b++) {
			donnee[bati[b]] = new Array;
			donnee['rap_' + bati[b]] = new Array;
			for (i = start; i <= nb_planet; i++) {
				donnee[bati[b]][i] = parseFloat(document.getElementById(bati[b] + i).value);
				donnee['rap_' + bati[b]][i] = parseFloat(document.getElementById('rap_' + bati[b] + i).value);
			}
		}
		technologieNRJ = parseFloat(document.getElementById('techno_energie').value);
		technologiePlasma = parseFloat(document.getElementById('techno_plasma').value);
		calcul();
	}



	function calcul() {
		ratio = new Array();
		cases = new Array();

		cases_base = new Array(0 <?php
									for ($i = $start; $i <= $nb_planet; $i++)
										echo ", " . ($user_building[$i]["fields_used"] - $user_building[$i]['M'] - $user_building[$i]['C'] - $user_building[$i]['D'] - $user_building[$i]['CES'] - $user_building[$i]['CEF']);
									?>);
		var NRJ = technologieNRJ;
		var Plasma = technologiePlasma;

		var speed = <?php
					echo $vitesse
					?>;

		energie = new Array();
		energie_tot = new Array();
		metal_heure = new Array();
		cristal_heure = new Array();
		deut_heure = new Array();
		metal_heure[nb_planet + 1] = 0;
		cristal_heure[nb_planet + 1] = 0;
		deut_heure[nb_planet + 1] = 0;


		var M_1_prod = new Array();
		var C_1_prod = new Array();
		var D_1_prod = new Array();
		var F_1_prod = new Array();
		var M_prod = 0;
		var C_prod = 0;
		var D_prod = 0;
		var F_prod_M = 0;
		var F_prod_C = 0;
		var F_prod_D = 0;
		for (i = start; i <= nb_planet; i++) {
			if (batimentsOGSpy[i][17] == 1) {
				temperature_max_1 = batimentsOGSpy[i][8];

				var M_1_conso = Math.round(consumption("M", donnee['M'][i]) * donnee['rap_M'][i] / 100);
				var C_1_conso = Math.round(consumption("C", donnee['C'][i]) * donnee['rap_C'][i] / 100);
				var D_1_conso = Math.round(consumption("D", donnee['D'][i]) * donnee['rap_D'][i] / 100);

				var nb_F_1 = 0;
				var FO_surprod = 1;
				if (donnee['FO'][i] > (donnee['M'][i] + donnee['C'][i] + donnee['D'][i]) * 8) {
					nb_F_1 = (donnee['M'][i] + donnee['C'][i] + donnee['D'][i]) * 8;
				} else {
					nb_F_1 = donnee['FO'][i];
				}
				//Calcul consommation avec rapport > 100
				if (donnee['rap_FO'][i] > 100) {
					FO_surprod = Math.round(donnee['rap_FO'][i] * 2) - 100;
					var F_1_conso = Math.round(consumption("FOR", nb_F_1) * FO_surprod / 100);
				} else {
					FO_surprod = Math.round(donnee['rap_FO'][i]);
					var F_1_conso = Math.round(consumption("FOR", nb_F_1) * donnee['rap_FO'][i] / 100);
				}

				var energie_conso = M_1_conso + C_1_conso + D_1_conso + F_1_conso;

				var CES_1_production = production("CES", donnee['SoP'][i], temperature_max_1, NRJ) * donnee['rap_SoP'][i] / 100;
				var CEF_1_production = production("CEF", donnee['FR'][i], temperature_max_1, NRJ) * donnee['rap_FR'][i] / 100;
				var Sat_1_production = production_sat(temperature_max_1, donnee['SS'][i]) * donnee['rap_SS'][i] / 100;
				if (isNaN(Sat_1_production)) Sat_1_production = production_sat(temperature_max_1, temperature_max_1 - 40) * donnee['SS'][i] * donnee['rap_SS'][i] / 100;
				var NRJ_1 = Math.round(CES_1_production + CEF_1_production + Sat_1_production);

				var NRJ_1_delta = NRJ_1 - energie_conso;
				if (isNaN(NRJ_1)) NRJ_1 = 0;

				//Prise en compte positions
				var position = ogame_findPlanetPosition(batimentsOGSpy[i][16]);
				switch (position) {
					case '1':
						CofM = "1";
						CofC = "1.4";
						CofD = "1";
						break;
					case '2':
						CofM = "1";
						CofC = "1.3";
						CofD = "1";
						break;
					case '3':
						CofM = "1";
						CofC = "1.2";
						CofD = "1";
						break;
					case '4':
						CofM = "1";
						CofC = "1";
						CofD = "1";
						break;
					case '5':
						CofM = "1";
						CofC = "1";
						CofD = "1";
						break;
					case '6':
						CofM = "1.17";
						CofC = "1";
						CofD = "1";
						break;
					case '7':
						CofM = "1.23";
						CofC = "1";
						CofD = "1";
						break;
					case '8':
						CofM = "1.35";
						CofC = "1";
						CofD = "1";
						break;
					case '9':
						CofM = "1.23";
						CofC = "1";
						CofD = "1";
						break;
					case '10':
						CofM = "1.17";
						CofC = "1";
						CofD = "1";
						break;
					case '11':
						CofM = "1";
						CofC = "1";
						CofD = "1";
						break;
					case '12':
						CofM = "1";
						CofC = "1";
						CofD = "1";
						break;
					case '13':
						CofM = "1";
						CofC = "1";
						CofD = "1";
						break;
					case '14':
						CofM = "1";
						CofC = "1";
						CofD = "1";
						break;
					case '15':
						CofM = "1";
						CofC = "1";
						CofD = "1";
						break;

					default:
						CofM = "1";
						CofC = "1";
						CofD = "1";
						break;
				}


				//Ratio de consommation d'énergie
				var ratio_conso = 0;
				if (energie_conso != 0) {
					var ratio_conso = NRJ_1 / energie_conso;
					if (ratio_conso > 1) ratio_conso = 1;
				}
				if (ratio_conso > 0) {
					BonusMaxForeuse = 0.5;
					if (class_collect.value == "1") {
						BonusForeuse = Math.min(nb_F_1 * 0.0003 * donnee['rap_FO'][i] / 100, BonusMaxForeuse);
					} else {
						BonusForeuse = Math.min(nb_F_1 * 0.0002 * donnee['rap_FO'][i] / 100, BonusMaxForeuse);
					}

					F_prod_M = Math.round(CofM * ratio_conso * BonusForeuse * Math.floor(speed * 30 * donnee['M'][i] * Math.pow(1.1, donnee['M'][i]) * (1)));
					F_prod_C = Math.round(CofC * ratio_conso * BonusForeuse * Math.floor(speed * 20 * donnee['C'][i] * Math.pow(1.1, donnee['C'][i]) * (1)));
					F_prod_D = Math.round(CofD * ratio_conso * BonusForeuse * Math.floor(speed * 10 * donnee['D'][i] * Math.pow(1.1, donnee['D'][i]) * (1.44 - 0.004 * temperature_max_1) * (1)));

					M_1_prod[i] = Math.round(CofM * ratio_conso * production("M", donnee['M'][i], temperature_max_1, NRJ, Plasma) * donnee['rap_M'][i] / 100) + F_prod_M;
					C_1_prod[i] = Math.round(CofC * ratio_conso * production("C", donnee['C'][i], temperature_max_1, NRJ, Plasma) * donnee['rap_C'][i] / 100) + F_prod_C;
					D_1_prod[i] = Math.round(CofD * ratio_conso * production("D", donnee['D'][i], temperature_max_1, NRJ, Plasma) * donnee['rap_D'][i] / 100) - Math.round(consumption("CEF", donnee['FR'][i]) * donnee['rap_FR'][i] / 100) + F_prod_D;
				} else {
					M_1_prod[i] = Math.round(production("M", 0, 0, 0));
					C_1_prod[i] = Math.round(production("C", 0, 0, 0));
					D_1_prod[i] = Math.round(production("D", 0, 0, 0));
				}


				prod_energie = NRJ_1;
				cons_energie = energie_conso;
				energie[i] = NRJ_1_delta;
				energie_tot[i] = prod_energie;
				ratio[i] = Math.floor(ratio_conso * 100) / 100;
				metal_heure[i] = M_1_prod[i];
				cristal_heure[i] = C_1_prod[i];
				deut_heure[i] = D_1_prod[i];

				var j = i - 100;
				if (global[j] == 1) {
					if (document.getElementById('global' + j).checked) {
						M_prod = M_prod + M_1_prod[i];
						C_prod = C_prod + C_1_prod[i];
						D_prod = D_prod + D_1_prod[i];
					}
				}
				//Binu retrait des 100 cases ajoutées pour afficher correctement la couleur
				cases[i] = cases_base[j] + donnee['M'][i] + donnee['C'][i] + donnee['D'][i] + donnee['SoP'][i] + donnee['FR'][i] - 100;
				//Fin correction
			}
		}

		metal_heure[nb_planet + 1] = M_prod;
		cristal_heure[nb_planet + 1] = C_prod;
		deut_heure[nb_planet + 1] = D_prod;

		ecrire();
	}

	function ecrire() {
		<?php
		for ($i = $start; $i <= $nb_planet; $i++) {
			if ($Planete[$i] == 1) {
				echo "if (batimentsOGSpy['" . $i . "'][17] == 1) {\n";
				echo "\tif (ratio[" . $i . "] == 1) couleur = 'og-success';\n\telse couleur = 'og-alert';\n";
				// echo "\tif (cases[".$i."] <= ".$user_building[$i]["fields"].") couleur2 = 'lime';\n\telse couleur2 = 'red';\n";
				echo "\tif (cases[" . $i . "] <= " . $binu_fields_used[$i] . ") couleur2 = 'og-success';\n\telse couleur2 = 'og-alert';\n";
				echo "\tdocument.getElementById('fact" . $i . "').innerHTML = '<span class=\'' + couleur + '\'>' + ratio[" . $i . "] + '</span>';\n";
				// echo "\tdocument.getElementById('cases".$i."').innerHTML = '<font color=\'' + couleur2 + '\'>' + format(".$user_building[$i]["fields_used"].") + '</font>';\n";
				echo "\tdocument.getElementById('cases" . $i . "').innerHTML = '<span class=\'' + couleur2 + '\'>' + format(" . $binu_fields_used[$i] . ") + '</span>';\n";
				echo "\tdocument.getElementById('cases_tot" . $i . "').innerHTML = format(" . $user_building[$i]["fields"] . ");\n";
				echo "\tdocument.getElementById('energie" . $i . "').innerHTML = '<span class=\'' + couleur + '\'>' + format(energie[" . $i . "]) + '</span>';\n";
				echo "\tdocument.getElementById('energie_tot" . $i . "').innerHTML = format(energie_tot[" . $i . "]);\n";
				echo "\tdocument.getElementById('prodh_M" . $i . "').innerHTML = '<span class=\'' + couleur + '\'>' + format(metal_heure[" . $i . "]) + '</span>';\n";
				echo "\tdocument.getElementById('prodh_C" . $i . "').innerHTML = '<span class=\'' + couleur + '\'>' + format(cristal_heure[" . $i . "]) + '</span>';\n";
				echo "\tdocument.getElementById('prodh_D" . $i . "').innerHTML = '<span class=\'' + couleur + '\'>' + format(deut_heure[" . $i . "]) + '</span>';\n";
				echo "\tdocument.getElementById('prodj_M" . $i . "').innerHTML = '<span class=\'' + couleur + '\'>' + format(24 * metal_heure[" . $i . "]) + '</span>';\n";
				echo "\tdocument.getElementById('prodj_C" . $i . "').innerHTML = '<span class=\'' + couleur + '\'>' + format(24 * cristal_heure[" . $i . "]) + '</span>';\n";
				echo "\tdocument.getElementById('prodj_D" . $i . "').innerHTML = '<span class=\'' + couleur + '\'>' + format(24 * deut_heure[" . $i . "]) + '</span>';\n";
				echo "} else document.getElementById('global" . $i . "').disabled = true;\n";
			}
		} ?>
		document.getElementById('prodh_mtot').innerHTML = format(metal_heure[nb_planet + 1]);
		document.getElementById('prodh_ctot').innerHTML = format(cristal_heure[nb_planet + 1]);
		document.getElementById('prodh_dtot').innerHTML = format(deut_heure[nb_planet + 1]);
		document.getElementById('prodh_ptot').innerHTML = format(Math.floor((metal_heure[nb_planet + 1] + cristal_heure[nb_planet + 1] + deut_heure[nb_planet + 1]) / 1000));
		document.getElementById('prodj_mtot').innerHTML = format(24 * metal_heure[nb_planet + 1]);
		document.getElementById('prodj_ctot').innerHTML = format(24 * cristal_heure[nb_planet + 1]);
		document.getElementById('prodj_dtot').innerHTML = format(24 * deut_heure[nb_planet + 1]);
		document.getElementById('prodj_ptot').innerHTML = format(Math.floor(24 * (metal_heure[nb_planet + 1] + cristal_heure[nb_planet + 1] + deut_heure[nb_planet + 1]) / 1000));
		document.getElementById('prods_mtot').innerHTML = format(24 * 7 * metal_heure[nb_planet + 1]);
		document.getElementById('prods_ctot').innerHTML = format(24 * 7 * cristal_heure[nb_planet + 1]);
		document.getElementById('prods_dtot').innerHTML = format(24 * 7 * deut_heure[nb_planet + 1]);
		document.getElementById('prods_ptot').innerHTML = format(Math.floor(24 * 7 * (metal_heure[nb_planet + 1] + cristal_heure[nb_planet + 1] + deut_heure[nb_planet + 1]) / 1000));
		func_rapport();
	}

	function func_rapport(ress) {
		if (ress > 0 && ress < 4) ressource = ress;
		rapport_arr = new Array('', deut_heure[nb_planet + 1], cristal_heure[nb_planet + 1], metal_heure[nb_planet + 1]);
		rapport = rapport_arr[ressource] / ressource;
		document.getElementById('rapport_m').innerHTML = Math.round(100 * metal_heure[nb_planet + 1] / rapport) / 100;
		document.getElementById('rapport_c').innerHTML = Math.round(100 * cristal_heure[nb_planet + 1] / rapport) / 100;
		document.getElementById('rapport_d').innerHTML = Math.round(100 * deut_heure[nb_planet + 1] / rapport) / 100;
	}

	function format(x) {
		var signe = '';
		if (x < 0) {
			x = Math.abs(x);
			signe = '-';
		}
		var str = x.toString(),
			n = str.length;
		if (n < 4) return (signe + x);
		else return (signe + ((n % 3) ? str.substr(0, n % 3) + '&nbsp;' : '')) + str.substr(n % 3).match(new RegExp('[0-9]{3}', 'g')).join('&nbsp;');
	}
	//window.onload = function () {Biper(); chargement();}
	window.onload = function() {
		chargement();
	}
</script>
<!-- FIN DU SCRIPT -->

<!--HTML -->
<div class="ogspy-mod-header">
	<h2><?php echo $lang['prod_uction_mod']; ?></h2>
</div>



<form name="Save" method="post" action="">
	<input id='s_save' type='hidden' value='0'>

	<table class="og-table og-full-table" id="simu">
		<thead>
			<tr>
				<th colspan="<?php echo $nb_planete_reel + 1; ?>">
					<input class="og-button" type='submit' value='<?php echo $lang['prod_save']; ?>' onClick='javascript:verif_donnee(1)'>&nbsp;<input class="og-button" ttype='submit' value='<?php echo $lang['prod_reset']; ?>' onClick="javascript:chargement()">
				</th>
			</tr>
			<tr>
				<th>
					<?php echo $lang['prod_planete']; ?>
				</th>
				<?php for ($i = $start; $i <= $nb_planet; $i++) : ?>
					<th>
						<?php $name[$i] = ($user_building[$i]["planet_name"] == "") ? "&nbsp;" : $user_building[$i]["planet_name"]; ?>
						<?php echo $name[$i]; ?>
					</th>
				<?php endfor; ?>
			</tr>
		</thead>
		<tbody>
			<tr>
				<td class="tdname">
					<?php echo $lang['prod_coordinates']; ?>
				</td>
				<?php for ($i = $start; $i <= $nb_planet; $i++) : ?>
					<td class="tdcontent">
						<?php $coordinates = ($user_building[$i]["coordinates"] == "") ? "&nbsp;" : "[" . $user_building[$i]["coordinates"] . "]"; ?>
						<?php echo $coordinates; ?>
					</td>
				<?php endfor; ?>
			</tr>
			<tr>
				<td class="tdname">
					<?php echo $lang['prod_temperature']; ?> <!--//Température maximale-->
				</td>
				<?php for ($i = $start; $i <= $nb_planet; $i++) : ?>
					<td class="tdcontent">
						<?php $temperature_max = ($user_building[$i]["temperature_max"] == "") ? "&nbsp;" : $user_building[$i]["temperature_max"]; ?>
						<?php echo $temperature_max; ?>
					</td>
				<?php endfor; ?>
			</tr>
			<tr>
				<td class="tdname">
					<?php echo $lang['prod_fields']; ?> <!--Cases-->
				</td>
				<?php for ($i = $start; $i <= $nb_planet; $i++) : ?>
					<td class="tdcontent">
						<?php $fields = ($user_building[$i]["fields"] == "0") ? "?" : $user_building[$i]["fields"]; ?>
						<?php $fields_used =  $user_building[$i]["fields_used"]; ?>
						<span id='cases<?php echo $i; ?>'><span class="og-success"><?php echo $fields; ?> </span> </span>/
						<span id='cases_tot<?php echo $i; ?>'><span class="og-success"><?php echo $fields_used; ?></span> </span>
					</td>
				<?php endfor; ?>
			</tr>
			<tr>
				<td class="tdname">
					<?php echo $lang['prod_energy']; ?> <!--Énergie-->
				</td>
				<?php for ($i = $start; $i <= $nb_planet; $i++) : ?>
					<td class="tdcontent">
						<span id='energie<?php echo $i; ?>'></span>/
						<span id='energie_tot<?php echo $i; ?>'></span>

					</td>
				<?php endfor; ?>
			</tr>
		</tbody>
		<thead>
			<tr>
				<th colspan="<?php echo $nb_planete_reel  + 1; ?>">
					<?php echo $lang['prod_buildings']; ?>
				</th>
			</tr>
		</thead>
		<tbody>
			<?php for ($b = 1; $b <= 5; $b++) : ?><!--Batiment-->
				<tr>
					<td class="tdname">
						<?php echo $lang['prod_building_' . $bati[$b]]; ?>
					</td>
					<?php for ($i = $start; $i <= $nb_planet; $i++) : ?>
						<td class="tdcontent">
							<a style='cursor: pointer; vertical-align: middle;' onClick='javascript:add(<?php echo  $b; ?>,<?php echo $i; ?>,-1)'>-</a>
							<input type='text' id='<?php echo $bati[$b] . $i; ?>' name='<?php echo $bati[$b] . $i; ?>' size='2' maxlength='2' onBlur='javascript:verif_donnee(0)' value='0'>
							<a style='cursor: pointer; vertical-align: middle;' onClick='javascript:add(<?php echo  $b; ?>,<?php echo $i; ?>,1)'>+</a>
							<select id='rap_<?php echo $bati[$b] . $i; ?>' name='rap_<?php echo $bati[$b] . $i; ?>' onChange='javascript:verif_donnee(0)'>
								<?php for ($j = 100; $j >= 0; $j = $j - 10) : ?>
									<option value='<?php echo $j; ?>'>
										<?php echo $j; ?>%
									</option>
								<?php endfor; ?>
							</select>
						</td>
					<?php endfor; ?>
				</tr>
			<?php endfor; ?>
			<tr>
				<td class="tdname">
					<?php echo $lang['prod_SS']; ?>
				</td>
				<?php for ($i = $start; $i <= $nb_planet; $i++) : ?>
					<td class="tdcontent">
						<a style='cursor: pointer; vertical-align: middle;' onClick='javascript:add(6,<?php echo $i; ?>,-1)'>-</a>
						<input type='text' id='<?php echo $bati[6] . $i; ?>' name='<?php echo $bati[6] . $i; ?>' size='2' maxlength='6' onBlur='javascript:verif_donnee(0)' value='0'>
						<input type='hidden' name='planete<?php echo $i; ?>' value='<?php echo $Planete[$i]; ?>'>
						<a style='cursor: pointer; vertical-align: middle;' onClick='javascript:add(6,<?php echo $i; ?>,1)'>+</a>
						<select id='rap_<?php echo $bati[6] . $i; ?>' name='rap_<?php echo $bati[6] . $i; ?>' onChange='javascript:verif_donnee(0)'>
							<?php for ($j = 100; $j >= 0; $j = $j - 10) : ?>
								<option value='<?php echo $j; ?>'>
									<?php echo $j; ?>%
								</option>
							<?php endfor; ?>
						</select>
					</td>
				<?php endfor; ?>
			</tr>

			<tr>
				<td class="tdname">
					<?php echo $lang['prod_FO']; ?>
				</td>
				<?php for ($i = $start; $i <= $nb_planet; $i++) : ?>
					<td class="tdcontent">
						<a style='cursor: pointer; vertical-align: middle;' onClick='javascript:add(7,<?php echo $i; ?>,-1)'>-</a>
						<input type='text' id='<?php echo $bati[7] . $i; ?>' name='<?php echo $bati[7] . $i; ?>' size='2' maxlength='6' onBlur='javascript:verif_donnee(0)' value='0'>
						<input type='hidden' name='planete<?php echo $i; ?>' value='<?php echo $Planete[$i]; ?>'>
						<a style='cursor: pointer; vertical-align: middle;' onClick='javascript:add(7,<?php echo $i; ?>,1)'>+</a>
						<select id='rap_<?php echo $bati[7] . $i; ?>' name='rap_<?php echo $bati[7] . $i; ?>' onChange='javascript:verif_donnee(0)'>
							<?php $startingCollect = ($class_collect == 1) ? 150 : 100; ?>
							<?php for ($j = $startingCollect; $j >= 0; $j = $j - 10) : ?>
								<option value='<?php echo $j; ?>'>
									<?php echo $j; ?>%
								</option>
							<?php endfor; ?>
						</select>
					</td>
				<?php endfor; ?>
			</tr>
		</tbody>
		<thead>
			<tr>
				<th colspan="<?php echo $nb_planete_reel + 1; ?>">
					<?php echo $lang['prod_tech_off']; ?>
				</th>
			</tr>
		</thead>
		<tbody>
			<tr>
				<td class="tdname">
					<?php echo $lang['prod_technology_En']; ?>
				</td>
				<td class="tdcontent">
					<a style='cursor: pointer;vertical-align: middle;' onClick='javascript:add(8,0,-1)'>-</a>
					<input type='text' id='techno_energie' name='techno_energie' size='2' maxlength='6' onBlur='javascript:verif_donnee(0)' value='0'>
					<a style='cursor: pointer;vertical-align: middle;' onClick='javascript:add (8,0,1)'>+</a>
				</td>
				<td class="tdname">
					<?php echo $lang['prod_technology_Pl']; ?>
				</td>
				<td class="tdcontent">
					<a style='cursor: pointer;vertical-align: middle;' onClick='javascript:add (9,0,-1)'>-</a>
					<input type='text' id='techno_plasma' name='techno_plasma' size='2' maxlength='6' onBlur='javascript:verif_donnee(0)' value='0'>
					<a style='cursor: pointer;vertical-align: middle;' onClick='javascript:add (9,0,1)'>+</a>
				</td>
				<td class="tdname" colspan="2" title="<?php echo $lang['prod_officer_E_help']; ?>">
					<label>
						<?php echo $lang['prod_officer_E']; ?>
						<input type='checkbox' id='c_off_ingenieur' name='c_off_ingenieur' onClick='javascript:verif_donnee(0)'>
					</label>
				</td>
				<td class="tdname" colspan="2" title="<?php echo $lang['prod_officer_G_help']; ?>">
					<label>
						<?php echo $lang['prod_officer_G']; ?>
						<input type='checkbox' id='c_off_geologue' name='c_off_geologue' onClick='javascript:verif_donnee(0)'>
					</label>
				</td>
				<td class="tdname" colspan="2" title="<?php echo $lang['prod_officer_full_help']; ?>">
					<label>
						<?php echo $lang['prod_officer_full']; ?>
						<input type='checkbox' id='c_off_full' name='c_off_full' onClick='javascript:verif_donnee(0)'>
					</label>
				</td>
				<td class="tdname" colspan="2" title="<?php echo $lang['prod_collect_help']; ?>">
					<label>
						<?php echo $lang['prod_collect']; ?>
						<input type='checkbox' id='c_class_collect' name='c_class_collect' onClick='javascript:verif_donnee(0)'>
					</label>
				</td>
			</tr>
		</tbody>
		<thead>
			<tr>
				<th colspan="<?php echo $nb_planete_reel + 1; ?>">
					<?php echo $lang['prod_prod_factor']; ?>
				</th>
			</tr>
		</thead>
		<tbody>
			<tr>
				<td class="tdname">
					<?php echo $lang['prod_prod_factor']; ?>
				</td>
				<?php for ($i = $start; $i <= $nb_planet; $i++) : ?>
					<td class="tdcontent">
						<span id='fact<?php echo $i; ?>'></span>
					</td>
				<?php endfor; ?>
			</tr>
		</tbody>
		<thead>
			<tr>
				<th colspan="<?php echo $nb_planete_reel + 1; ?>">
					<?php echo $lang['prod_prod_hour']; ?>
				</th>
			</tr>
		</thead>
		<tbody>
			<?php for ($b = 1; $b <= 3; $b++) : ?>
				<tr>
					<td class="tdname">
						<?php echo $lang['prod_building_' . $bati[$b]]; ?>
					</td>
					<?php for ($i = $start; $i <= $nb_planet; $i++) : ?>
						<td class="tdcontent">
							<span id='prodh_<?php echo $bati[$b] . $i; ?>'></span>
						</td>
					<?php endfor; ?>
				</tr>
			<?php endfor; ?>
		</tbody>
		<thead>
			<tr>
				<th colspan="<?php echo $nb_planete_reel + 1; ?>">
					<?php echo $lang['prod_prod_day']; ?>
				</th>
			</tr>
		</thead>
		<tbody>
			<?php for ($b = 1; $b <= 3; $b++) : ?>
				<tr>
					<td class="tdname">
						<?php echo $lang['prod_building_' . $bati[$b]]; ?>
					</td>
					<?php for ($i = $start; $i <= $nb_planet; $i++) : ?>
						<td class="tdcontent">
							<span id='prodj_<?php echo $bati[$b] . $i; ?>'></span>
						</td>
					<?php endfor; ?>
				</tr>
			<?php endfor; ?>
		</tbody>
		<thead>
			<tr>
				<th colspan="<?php echo $nb_planete_reel + 1; ?>">
					<?php echo  $lang['prod_total_prod']; ?>
				</th>
			</tr>
		</thead>
		<tbody>
			<tr>
				<td class="tdname">
					<a style='cursor: pointer;vertical-align: middle;' onClick='javascript:selection(0)' title='<?php echo $lang['prod_none']; ?>'>-</a>
					<?php echo $lang['prod_account']; ?>
					<a style='cursor: pointer;vertical-align: middle;' onClick='javascript:selection(1)' title='<?php echo $lang['prod_all']; ?>'>+</a>
				</td>
				<?php for ($i = $start; $i <= $nb_planet; $i++) : ?>
					<?php $j = $i - $start + 1; ?>
					<?php $checkbox = (($Planete[$i] == 1)) ? "checkbox" : "hidden"; ?>
					<td class="tdcontent">
						<label>
							<input type='<?php echo $checkbox; ?>' id='global<?php echo $j; ?>' name='global<?php echo $j; ?>' onClick='javascript:verif_donnee(0)'>&nbsp;<?php echo $name[$i]; ?></label>
					</td>
				<?php endfor; ?>
			</tr>
			<tr>
				<td class="tdname">
					<?php echo $lang['prod_hour']; ?>
				</td>
				<td class="tdname">
					<?php echo $lang['prod_M']; ?>
				</td>
				<td class="tdcontent">
					<span class="og-highlight" id='prodh_mtot'></span>
					</th>
				<td class="tdname">
					<?php echo $lang['prod_C']; ?></a></th>
				<td class="tdcontent">
					<span class="og-highlight" id='prodh_ctot'></span>
					</th>
				<td class="tdname">
					<?php echo $lang['prod_D']; ?>
				</td>
				<td class="tdcontent">
					<span class="og-highlight" id='prodh_dtot'></span>
				</td>
				<td class="tdname">
					<?php echo $lang['prod_points']; ?>
				</td>
				<td class="tdcontent">
					<span class="og-highlight" id='prodh_ptot'></span>
				</td>
				<td class="tdname">
					<?php echo $lang['prod_hour']; ?>
				</td>
			</tr>
			<tr>
				<th><a><?php echo $lang['prod_day']; ?></a></th>
				<td class="tdname">
					<?php echo $lang['prod_M']; ?>
				</td>
				<td class="tdcontent">
					<span class="og-highlight" id='prodj_mtot'></span>
					</th>
				<td class="tdname">
					<?php echo $lang['prod_C']; ?></a></th>
				<td class="tdcontent">
					<span class="og-highlight" id='prodj_ctot'></span>
					</th>
				<td class="tdname">
					<?php echo $lang['prod_D']; ?>
				</td>
				<td class="tdcontent">
					<span class="og-highlight" id='prodj_dtot'></span>
				</td>
				<td class="tdname">
					<?php echo $lang['prod_points']; ?>
				</td>
				<td class="tdcontent">
					<span class="og-highlight" id='prodj_ptot'></span>
				</td>
				<td class="tdname">
					<?php echo $lang['prod_day']; ?>
				</td>
			</tr>
			<tr>
				<th><a><?php echo $lang['prod_week']; ?></a></th>
				<td class="tdname">
					<?php echo $lang['prod_M']; ?>
				</td>
				<td class="tdcontent">
					<span class="og-highlight" id='prods_mtot'></span>
					</th>
				<td class="tdname">
					<?php echo $lang['prod_C']; ?></a></th>
				<td class="tdcontent">
					<span class="og-highlight" id='prods_ctot'></span>
					</th>
				<td class="tdname">
					<?php echo $lang['prod_D']; ?>
				</td>
				<td class="tdcontent">
					<span class="og-highlight" id='prods_dtot'></span>
				</td>
				<td class="tdname">
					<?php echo $lang['prod_points']; ?>
				</td>
				<td class="tdcontent">
					<span class="og-highlight" id='prods_ptot'></span>
				</td>
				<td class="tdname">
					<?php echo $lang['prod_week']; ?>
				</td>
			</tr>
			<tr>
				<td class="tdname">
					<?php echo $lang['prod_ratio']; ?>
				</td>
				<td class="tdname" onClick="javascript:func_rapport(3)" title="<?php echo $lang['prod_ref']; ?>">
					<img style="cursor: help;" src="images/help_2.png" alt="?">
					<?php echo $lang['prod_M']; ?>
				</td>
				<td class="tdcontent" onClick="javascript:func_rapport(3)" title="<?php echo $lang['prod_ref']; ?>">
					<span class="og-highlight" id='rapport_m'></span>
					</th>
				<td class="tdname" onClick="javascript:func_rapport(2)" title="<?php echo $lang['prod_ref']; ?>">
					<img style="cursor: help;" src="images/help_2.png" alt="?">
					<?php echo $lang['prod_C']; ?>
				</td>
				<td class="tdcontent" onClick="javascript:func_rapport(2)" title="<?php echo $lang['prod_ref']; ?>">
					<span class="og-highlight" id='rapport_c'></span>
				</td>
				<td class="tdname" onClick="javascript:func_rapport(1)" title="<?php echo $lang['prod_ref']; ?>">
					<img style="cursor: help;" src="images/help_2.png" alt="?"> <?php echo $lang['prod_D']; ?>
				</td>
				<td class="tdcontent" onClick="javascript:func_rapport(1)" title="<?php echo $lang['prod_ref']; ?>">
					<span class="og-highlight" id='rapport_d'></span>
				</td>
			</tr>
		</tbody>
	</table>
</form>


<div class="ogspy-mod-footer">
	<p>
		<?php
		echo "<div align=center><font size='2'>" . sprintf($lang['prod_created_by'], $mod_version, $creator_name, $modifier_name1, $modifier_name2, $modifier_name3) . "</font><br />" .
			"<div align=center><font size='2'>" . sprintf($lang['prod_updated_by'], $mod_version, $updator_name) . "</font><br />" .
			"<font size='1'><a href='" . $forum_link . "' target='_blank'>" . $lang['prod_forum'] . "</a>.</font></div>"; ?>
	</p>
</div>

<?php
require_once("views/page_tail.php");
