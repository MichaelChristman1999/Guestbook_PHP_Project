<!DOCTYPE HTML>
2 <html>
3 <head>
    4 <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    5 <meta name="viewport" content="width=device-width, initial-scale=1.0">
    6 <title><?php echo (isset($pageTitle)) ? $pageTitle : 'Some Content Site'; ?></title>
    7 <!--[if IE]>
    8 <script src="http://html5shiv.googlecode.com/svn/trunk/html5.js"></script>
    9 <![endif]-->
    10 <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.7.2/jquery.min.js">
    </script>
    11 <script src="js/custom-jquery.js"></script>
    12 <link rel="stylesheet" href="css/reset.css">
     <link rel="stylesheet" href="css/fonts/fonts.css">
     <link rel="stylesheet" href="css/main.css">
     <!--[if lt IE 8]>
     <link rel="stylesheet" href="css/ie6-7.css">
     <![endif]-->
     </head>
 <!-- # header.inc.php - Script 9.1 -->
 <body>
 <header>
     <h1>Content Site<span>Home to lots of great content!</span></h1>
     <nav>
         <ul>
             <li><a href="index.php">Home</a></li><li><a href="#">Archives</a></li>
            <li><a href="contact.php">Contact</a></li><li><?php if ($user) { echo '<a href="logout.php">Logout</a>'; }
                else { echo '<a href="login.php">Login</a>'; } ?></li><li><a href="#">Register</a></li>
             </ul>
         </nav>
    </header>