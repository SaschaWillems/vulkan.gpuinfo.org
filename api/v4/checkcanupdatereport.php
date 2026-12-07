<?php
/** 		
 *
 * Vulkan hardware capability database back-end
 *	
 * Copyright (C) 2020-2024 by Sascha Willems (www.saschawillems.de)
 *	
 * This code is free software, you can redistribute it and/or
 * modify it under the terms of the GNU Affero General Public
 * License version 3 as published by the Free Software Foundation.
 *	
 * Please review the following information to ensure the GNU Lesser
 * General Public License version 3 requirements will be met:
 * http://www.gnu.org/licenses/agpl-3.0.de.html
 *	
 * The code is distributed WITHOUT ANY WARRANTY; without even the
 * implied warranty of MERCHANTABILITY or FITNESS FOR A PARTICULAR
 * PURPOSE.  See the GNU AGPL 3.0 for more details.		
 *
 */

/**
 * Implements report update check logic
 * A report can be updated if:
 *  - Extensions are missing
 *  - If the newer report has Core 1.1 features and/or properties that the old report is lacking
 *  - If the newer report has Core 1.2 features and/or properties that the old report is lacking
 *  - If the newer report has Core 1.3 features and/or properties that the old report is lacking
 *  - If the newer report has Core 1.4 features and/or properties that the old report is lacking
 *  - If the newer report has extension features and/or properties that the old report is lacking
 *  - If the newer report has profiles that the old report is lacking
 *  - If the newer report has image/buffer formats that the old report is lacking
 *  - If the newer report has surface formats that the old report is lacking (see https://github.com/SaschaWillems/VulkanCapsViewer/issues/177)
 */

include './../../database/database.class.php';

function check_extension_list_updatable($report, $compare_id, &$updatable)
{
	$stmnt = DB::$connection->prepare('SELECT count(*) from deviceextensions de join extensions e on de.extensionid = e.id where reportid = :reportid and trim(name) != ""');
	$stmnt->execute(['reportid' => $compare_id]);
	$count_report = 0;
	foreach ($report['extensions'] as $ext_report) {
		// Some devices report empty extensions, skip them	
		if (trim($ext_report['extensionName']) == "") {
			continue;
		}
		$count_report ++;
	}
	$count_database = intval($stmnt->fetchColumn());
	if ($count_report > $count_database) {
		$updatable[] = 'Vulkan extension list';
		return true;
	}
}

function check_core11_data_updatable($report, $compare_id, &$updatable)
{
	$result = false;
	if (array_key_exists('core11', $report)) {
		if (array_key_exists('features', $report['core11'])) {
			// Update allowed if features are present in new report, but no in old report
			if ((is_array($report['core11']['features'])) && (count($report['core11']['features']) > 0)) {
				$stmnt = DB::$connection->prepare("SELECT * from devicefeatures11 where reportid = :reportid");
				$stmnt->execute(['reportid' => $compare_id]);
				if ($stmnt->rowCount() == 0) {
					$updatable[] = 'Vulkan core 1.1 features';
					$result = true;
				}
			}
		}
		if (array_key_exists('properties', $report['core11'])) {
			// Update allowed if properties are present in new report, but no in old report
			if ((is_array($report['core11']['properties'])) && (count($report['core11']['properties']) > 0)) {
				$stmnt = DB::$connection->prepare("SELECT * from deviceproperties11 where reportid = :reportid");
				$stmnt->execute(['reportid' => $compare_id]);
				if ($stmnt->rowCount() == 0) {
					$updatable[] = 'Vulkan core 1.1 properties';
					$result = true;
				}
			}
		}
	}
	return $result;
}

function check_core12_data_updatable($report, $compare_id, &$updatable)
{
	$result = false;
	if (array_key_exists('core12', $report)) {
		if (array_key_exists('features', $report['core12'])) {
			// Update allowed if features are present in new report, but no in old report
			if ((is_array($report['core12']['features'])) && (count($report['core12']['features']) > 0)) {
				// Update allowed if no features present in old report 
				$stmnt = DB::$connection->prepare("SELECT * from devicefeatures12 where reportid = :reportid");
				$stmnt->execute(['reportid' => $compare_id]);
				if ($stmnt->rowCount() == 0) {
					$updatable[] = 'Vulkan core 1.2 features';
					$result = true;
				}
			}
		}
		if (array_key_exists('properties', $report['core12'])) {
			// Update allowed if properties are present in new report, but no in old report
			if ((is_array($report['core12']['properties'])) && (count($report['core12']['properties']) > 0)) {
				$stmnt = DB::$connection->prepare("SELECT * from deviceproperties12 where reportid = :reportid");
				$stmnt->execute(['reportid' => $compare_id]);
				if ($stmnt->rowCount() == 0) {
					$updatable[] = 'Vulkan core 1.2 properties';
					$result = true;
				}
			}
		}
	}
	return $result;
}

function check_core13_data_updatable($report, $compare_id, &$updatable)
{
	$result = false;
	if (array_key_exists('core13', $report)) {
		if (array_key_exists('features', $report['core13'])) {
			// Update allowed if features are present in new report, but no in old report
			if ((is_array($report['core13']['features'])) && (count($report['core13']['features']) > 0)) {
				// Update allowed if no features present in old report 
				$stmnt = DB::$connection->prepare("SELECT * from devicefeatures13 where reportid = :reportid");
				$stmnt->execute(['reportid' => $compare_id]);
				if ($stmnt->rowCount() == 0) {
					$updatable[] = 'Vulkan core 1.3 features';
					$result = true;
				}
			}
		}
		if (array_key_exists('properties', $report['core13'])) {
			// Update allowed if properties are present in new report, but no in old report
			if ((is_array($report['core13']['properties'])) && (count($report['core13']['properties']) > 0)) {
				$stmnt = DB::$connection->prepare("SELECT * from deviceproperties13 where reportid = :reportid");
				$stmnt->execute(['reportid' => $compare_id]);
				if ($stmnt->rowCount() == 0) {
					$updatable[] = 'Vulkan core 1.3 properties';
					$result = true;
				}
			}
		}
	}
	return $result;
}

function check_core14_data_updatable($report, $compare_id, &$updatable)
{
	$result = false;
	if (array_key_exists('core14', $report)) {
		if (array_key_exists('features', $report['core14'])) {
			// Update allowed if features are present in new report, but no in old report
			if ((is_array($report['core14']['features'])) && (count($report['core14']['features']) > 0)) {
				// Update allowed if no features present in old report 
				$stmnt = DB::$connection->prepare("SELECT * from devicefeatures14 where reportid = :reportid");
				$stmnt->execute(['reportid' => $compare_id]);
				if ($stmnt->rowCount() == 0) {
					$updatable[] = 'Vulkan core 1.4 features';
					$result = true;
				}
			}
		}
		if (array_key_exists('properties', $report['core14'])) {
			// Update allowed if properties are present in new report, but no in old report
			if ((is_array($report['core14']['properties'])) && (count($report['core14']['properties']) > 0)) {
				$stmnt = DB::$connection->prepare("SELECT * from deviceproperties14 where reportid = :reportid");
				$stmnt->execute(['reportid' => $compare_id]);
				if ($stmnt->rowCount() == 0) {
					$updatable[] = 'Vulkan core 1.4 properties';
					$result = true;
				}
			}
		}
	}
	return $result;
}

function check_extension_features_updatable($report, $compare_id, &$updatable)
{
	if (array_key_exists('extended', $report)) {
		if (array_key_exists('devicefeatures2', $report['extended'])) {
			if ((is_array($report['extended']['devicefeatures2'])) && (count($report['extended']['devicefeatures2']) > 0)) {
				// Update allowed if number of extended features in the new report is higher than what's stored on the databae
				$stmnt = DB::$connection->prepare("SELECT count(*) from devicefeatures2 where reportid = :reportid");
				$stmnt->execute(['reportid' => $compare_id]);
				$count_report = count($report['extended']['devicefeatures2']);
				$count_database = intval($stmnt->fetchColumn());
				if ($count_report > $count_database) {
					$updatable[] = 'Vulkan extension features';
					return true;
				}
			}
		}
	}
	return false;
}

function check_extension_properties_updatable($report, $compare_id, &$updatable)
{
	if (array_key_exists('extended', $report)) {
		if (array_key_exists('deviceproperties2', $report['extended'])) {
			if ((is_array($report['extended']['deviceproperties2'])) && (count($report['extended']['deviceproperties2']) > 0)) {
				// Update allowed if number of extended properties in the new report is higher than what's stored on the databae
				$stmnt = DB::$connection->prepare("SELECT count(*) from deviceproperties2 where reportid = :reportid");
				$stmnt->execute(['reportid' => $compare_id]);
				// Some implementations may report duplicate extension properties, so we make sure the values are unique
				$props_unique = array_unique($report['extended']['deviceproperties2'], SORT_REGULAR);
				$count_report = count($props_unique);
				$count_database = intval($stmnt->fetchColumn());
				if ($count_report > $count_database) {
					$updatable[] = 'Vulkan extension properties';
					return true;
				}
			}
		}
	}
	return false;
}

function check_profiles_updatable($report, $compare_id, &$updatable)
{
	if (array_key_exists('profiles', $report)) {
		$stmnt = DB::$connection->prepare("SELECT name from deviceprofiles dp join profiles p on p.id = dp.profileid where reportid = :reportid");
		$stmnt->execute(['reportid' => $compare_id]);
		$profiles_database = $stmnt->fetchAll(PDO::FETCH_COLUMN, 0);
		// Check if at least one profile is missing
		$jsonnode = $report['profiles'];
		$profile_missing = false;
		foreach ($jsonnode as $profile) {
			if (!in_array($profile['profileName'], $profiles_database)) {
				$profile_missing = true;
				break;
			}
		}
		if ($profile_missing) {
			$updatable[] = 'Vulkan profiles';
			return true;
		}
	}
	return false;
}

function check_formats_updatable($report, $compare_id, &$updatable)
{
	if (array_key_exists('formats', $report) && is_array($report['formats'])) {
		$stmnt = DB::$connection->prepare("SELECT formatid from deviceformats where reportid = :reportid");
		$stmnt->execute(['reportid' => $compare_id]);
		$formats_db = array_flip($stmnt->fetchAll(PDO::FETCH_COLUMN, 0));
		foreach ($report['formats'] as $format_report) {
			if (!is_array($format_report) || !isset($format_report[0], $format_report[1]) || !is_array($format_report[1])) {
				continue;
			}
			$format_id = filter_var($format_report[0], FILTER_VALIDATE_INT);
			if ($format_id === false || isset($formats_db[$format_id])) {
				continue;
			}
			$props = $format_report[1];
			if (!isset($props['linearTilingFeatures'], $props['optimalTilingFeatures'], $props['bufferFeatures'], $props['supported'])) {
				continue;
			}
			if (!preg_match('/^\d+$/', (string) $props['linearTilingFeatures']) ||
				!preg_match('/^\d+$/', (string) $props['optimalTilingFeatures']) ||
				!preg_match('/^\d+$/', (string) $props['bufferFeatures'])) {
				continue;
			}
			$updatable[] = 'Vulkan formats';
			return true;
		}
	}
	return false;
}

function check_surface_formats_updatable($report, $compare_id, &$updatable)
{
	// surfacecapabilites is a typo, but that has to stay until the client app is fixed
	if (array_key_exists('surfacecapabilites', $report)) {
		$stmnt = DB::$connection->prepare("SELECT format, colorSpace from devicesurfaceformats where reportid = :reportid");
		$stmnt->execute(['reportid' => $compare_id]);
		$formats_db = $stmnt->fetchAll(PDO::FETCH_ASSOC);
		// Check if at least one entry
		foreach ($report['surfacecapabilites']['surfaceformats'] as $format_report) {
			$entry_found = false;
			foreach ($formats_db as $format_db) {
				if (($format_db['colorSpace'] == $format_report['colorSpace']) && ($format_db['format'] == $format_report['format'])) {
					$entry_found = true;
					break;
				}
			}
			if (!$entry_found) {
				$updatable[] = 'Surface format';
				return true;
			}
		}
	}
	return false;
}

if (!isset($_GET['reportid'])) {
	header('HTTP/1.1 400 No report id set');
	exit();
}

$reportid = (int) ($_GET['reportid']);

// Check if report is present
DB::connect();
$stmnt = DB::$connection->prepare("SELECT * from reports where id = :reportid");
$stmnt->execute(['reportid' => $reportid]);
$report_present = $stmnt->rowCount() > 0;
DB::disconnect();
if (!$report_present) {
	header('HTTP/1.1 404 No report with that id found');
	exit();
}

$MAX_FILESIZE = 512 * 1024;
$upload_file_name = $_FILES['data']['name'];
if ($_FILES['data']['size'] > $MAX_FILESIZE) {
	echo "File exceeds size limitation of 512 KByte!";
	exit();
}
$ext = pathinfo($upload_file_name, PATHINFO_EXTENSION);
if ($ext != 'json') {
	echo "Report '$file' is not of file type json!";
	exit();
}
$path = './';
$file_name = uniqid('report_update_check') . 'json';
move_uploaded_file($_FILES['data']['tmp_name'], $path . $file_name) or die('');

$jsonFile = file_get_contents($file_name);
$report = json_decode($jsonFile, true);

// Check if reports match
DB::connect();
$stmnt = DB::$connection->prepare("SELECT * from reports where
		devicename = :devicename and 
		driverversion = :driverversion and
		osname = :osname and
		osversion = :osversion and
		osarchitecture = :osarchitecture and
		apiversion = :apiversion and
		id = :reportid");
$params = [
	'devicename' => $report['properties']['deviceName'],
	'driverversion' => $report['properties']['driverVersionText'],
	'osname' => $report['environment']['name'],
	'osversion' => $report['environment']['version'],
	'osarchitecture' => $report['environment']['architecture'],
	'apiversion' => $report['properties']['apiVersionText'],
	'reportid' => $reportid
];
$stmnt->execute($params);
$report_match = $stmnt->rowCount() > 0;
DB::disconnect();
if (!$report_match) {
	header('HTTP/1.1 400 Devices do not match');
	exit();
}

$updatable = [];
try {
	DB::connect();
	check_extension_list_updatable($report, $reportid, $updatable);
	check_core11_data_updatable($report, $reportid, $updatable);
	check_core12_data_updatable($report, $reportid, $updatable);
	check_core13_data_updatable($report, $reportid, $updatable);
	check_core14_data_updatable($report, $reportid, $updatable);
	check_extension_features_updatable($report, $reportid, $updatable);
	check_extension_properties_updatable($report, $reportid, $updatable);
	check_profiles_updatable($report, $reportid, $updatable);
	check_formats_updatable($report, $reportid, $updatable);
	check_surface_formats_updatable($report, $reportid, $updatable);
	DB::disconnect();
	$can_update = count($updatable) > 0;
	if ($can_update) {
		header('HTTP/1.1 200 update_allowed');
		header('Content-Type: application/json');
		echo json_encode(['canupdate' => true, 'updatable' => $updatable]);
	} else {
		header('HTTP/1.1 200 update_not_allowed');
		header('Content-Type: application/json');
		echo json_encode(['canupdate' => false]);
	}
} catch (Exception $e) {
	header('HTTP/1.1 500 error');
	echo "Server error";
} finally {
	unlink($path . $file_name);
}