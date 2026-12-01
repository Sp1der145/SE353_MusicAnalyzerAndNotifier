<?php
/***
	PHP MYSQL EMAIL REPORTER
	Script Written by Julian Young at Jellyhound
	SQLREPORTER is Copyrighted to Jellyhound 2011-2017 - Not to be resold.
	PHPMailer is Distributed under the Lesser General Public License (LGPL)
	TCPDF is Distributed under the Lesser General Public License (LGPL)
		
	Website: http://www.jellyhound.co.uk
	
	Version: 4.6 - JAN 2017
	
	If you have any queries please do not hesitate to email me at help@jellyhound.co.uk
***/

include ('config.php');
require_once('PHPMailer/class.phpmailer.php');
require_once('PHPMailer/class.smtp.php');
include ('sqlreporter.php');

/****** EMAIL CONFIGURATION ******/

//Setup Email Subject
$subject = 'Subject of email';

//Color is the color report table, it can be set to be 'red', 'grey', 'green', 'blue' or 'compatibility'
$color = 'blue';

//Add a message to the header of the report, use plain text, or better still HTML and link to images
$header = '<img src="http://www.julian-young.com/mysqlreporter/gfx/report-header-image.png"/><h3>REPORT NAME</h3>';

//Add a message to the footer of the report, use plain text, or better still HTML and link to images
$footer = '<br /><br /><img src="http://www.julian-young.com/mysqlreporter/gfx/report-footer-image.png"/>';

/****** SEND A REPORT TO EVERY USER ******/

$link = new PDO(DB_TYPE.':host='.DB_SERVER.';dbname='.DB_DATABASE.';charset='.MY_CHARSET, DB_USER, DB_PASS);
$link->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$users = $link->query('SELECT email FROM users ORDER BY created_at')->fetchAll(PDO::FETCH_COLUMN);

foreach ($users as $email)
{
	//Only this user's own data goes in their report
	$query = 'SELECT email AS "Email", created_at AS "Joined" FROM users WHERE email = '.$link->quote($email);

	$report = generateReport($query, $header, $footer, $color);
	html_email($email, $subject, $report);
}

echo 'Done: '.count($users).' user(s) processed.<br />';

?>