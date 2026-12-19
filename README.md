# CMSC127_OnlineStore

How to run
Create a MySQL database then import database.sql.
Configure connection by opening htdocs/config.php
	$connection = mysqli_connect(
    		"sql109.infinityfree.com",
    		"if0_43595313",
    		"tJ56A1TbnlA",
    		"if0_43595313_online_retail_store"
	);

	Changing to: 
	$connection = mysqli_connect(
    		"localhost",
    		"root",
    		"",
    		"database_name" //Youre the one who sets this name
	);
Run XAMPP and open the htdocs/index.php
>assets
	This folder is mainly for holding assets used in the website such as photos.
>htdocs
	Inside this folder are sub folders containing essential files needed for proper operation of the website these subfolders are named below:
		1. crudOperations
			Only contains delete.php used to handle user deletion in userList. 
		2. icons
			Shouldve contained all icons used for the website (insignificant)
		3. pages
			Contains all files, mostly pages used for the website.
		4. phpFiles
			Inside the folder are files that handle page authorization for RBAC and logout logic for the website.
	Aside from these subfolders htdocs also contains files that help the user 
		index.php - Website entrypoint; redirects user to loginScreen or dashboard
		config.php - Sets up database connection; This is setup for infinityfree hosting
		database.sql - Database schema.
		style.css - Shared stylesheet for some elemenets in the website. Most of the styling happen in side /pages files.
		functions.js - js functions that handles table visibility functions like edit and delete.
