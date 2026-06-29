<?php # Page.php - Script 9.5
// This script defines the Page class.

/* Class Page.
5 * The class contains six attributes: id, creatorId, title, content, dateAdded, and
dateUpdated.
6 * The attributes match the corresponding database columns.
7 * The class contains seven methods:
8 * - getId()
9 * - getCreatorId()
10 * - getTitle()
11 * - getContent()
12 * - getDateAdded()
13 * - getDateUpdated()
14 * - getIntro()
15 */
 class Page {

 // All attributes correspond to database columns.
 // All attributes are protected.
 protected $id = null;
 protected $creatorId = null;
 protected $title = null;
 protected $content = null;
 protected $dateAdded = null;
 protected $dateUpdated = null;

 // No need for a constructor!
 // Six methods for returning attribute values:
 function getId() {
 return $this->id;
 }
 function getCreatorId() {
 return $this->creatorId;
 }
 function getTitle() {
 return $this->title;
 }
 function getContent() {
 return $this->content;
 }
 function getDateAdded() {
 return $this->dateAdded;
 }
 function getDateUpdated() {
 return $this->dateUpdated;
 }
 // Method returns the first X characters from the content:
 function getIntro($count = 200) {
 return substr(strip_tags ($this->content), 0, $count) . '...';
 }

} // End of Page class

<?php # page.php - Script 9.9
 // This page displays a single page of content.

 // Need the utilities file:
 require('utilities.inc.php');

 try {

 // Validate the page ID:
 if (!isset($_GET['id']) || !filter_var($_GET['id'], FILTER_VALIDATE_INT, array
        ('min_range' => 1))) {
         throw new Exception('An invalid page ID was provided to this page.');
 }

 // Fetch the page from the database:
 $q = 'SELECT id, title, content, DATE_FORMAT(dateAdded, "%e %M %Y") AS dateAdded
FROM pages WHERE id=:id';
 $stmt = $pdo->prepare($q);
 $r = $stmt->execute(array(':id' => $_GET['id']));

 // If the query ran okay, fetch the record into an object:
 if ($r) {
        $stmt->setFetchMode(PDO::FETCH_CLASS, 'Page');
 $page = $stmt->fetch();

 // Confirm that it exists:
 if ($page) {

 // Set the browser title to the page title:
 $pageTitle = $page->getTitle();

 // Create the page:
 include('header.inc.php');
 include('views/page.html');

 } else {
             throw new Exception('An invalid page ID was provided to this page.');
 }
 } else {
         throw new Exception('An invalid page ID was provided to this page.');
 }

 } catch (Exception $e) { // Catch generic Exceptions.

 $pageTitle = 'Error!';
 include('header.inc.php');
 include('views/error.html');

 }

 // Include the footer:
// include('includes/footer.inc.php');
?>
