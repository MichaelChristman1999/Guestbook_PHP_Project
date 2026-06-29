<?php # User.php - Script 9.6
 // This script defines the User class.

 /* Class User.
5 * The class contains six attributes: id, userType, username, email, pass, and
dateAdded.
6 * The attributes match the corresponding database columns.
7 * The class contains four methods:
8 * - getId()
9 * - isAdmin()
10 * - canEditPage()
11 * - canCreatePage()
12 */
 class User {

// All attributes correspond to database columns.

// All attributes are protected.
 protected $id = null;
 protected $userType = null;
 protected $username = null;
 protected $email = null;
 protected $pass = null;
 protected $dateAdded = null;

 // Method returns the user ID:
 function getId() {
        #xA0; return $this->id;
 }

 // Method returns a Boolean if the user is an administrator:
 function isAdmin() {
         return ($this->userType == 'admin');
 }

 // Method returns a Boolean indicating if the user is an administrator
 // or if the user is the original author of the provided page:
 function canEditPage(Page $p) {
         return ($this->isAdmin() || ($this->id == $page->getCreatorId()));
 }

 // Method returns a Boolean indicating if the user is an administrator or an
//author:
 function canCreatePage() {
         return ($this->isAdmin() || ($this->userType == 'author'));
 }

 } // End of User class.
