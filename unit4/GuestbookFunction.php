<?php


class GuestbookFunction extends UtilityFunction
{
    function showHeader(){
        ?>
        <header>
            <h1>Michael's Cool Guestbook</h1>
            <div class="user-login">
                <?= getTopNav() ?>
                <p class="welcome">Welcome Guest</p>
            </div>
        </header>
        <?php
    }

    function getTopNav()
    {
        $str = "
    <nav>
    <ul>
        <li><a href='index.php'>Home</a></li>
        <li><a href='view.php'>View Guestbook</a></li>
        <li><a href='signup.php'>Sign Guestbook</a></li>";

        return $str;

        if (!$_SESSION['user']){
            $str .= "<li><a href='register.php'</a>Register</li> 
        <li><a href='login.php'</a>Login</li>";
        } else {
            $str .= "<li><a href='logout.php'>Logout</a></li>";
        }

        $str .= "</ul></nav>";

        return $str;
    }

    function showGuestBook($handle,$table){
        ?>
        <table class="guestbook_table" cellpadding="0" cellspacing="0">
            <thead>
            <tr>
                <th>No.</th>
                <th>Name</th>
                <th>Email</th>
                <?php
                if (isset($_SESSION['user']))
                ?>
                <th>Actions</th>
            </tr>
            </thead>
            <tbody>
            <?php
            $result = getAllRecords($handle, $table);
            $counter = 1;
            while ($row = mysqli_fetch_array($result)) {
                ?>
                <tr>
                    <td><?= $counter++ ?></td>
                    <td><?= $row['name'] ?></td>
                    <td><?= $row['email'] ?></td>
                    <td>
                        <ul>
                            <li><a href="edit.php?id=<?= $row['id'] ?>">Edit</a></li>
                            <li><a href="delete.php?id=<?= $row['id'] ?>">Delete</a></li>
                        </ul>
                    </td>
                </tr>
            <?php } ?>
            </tbody>
        </table>

        <?php
    }

    function showEditForm($result)
    {
        $row = mysqli_fetch_array($result);
        ?>
        <form name="guest_book" id="guest_book" action="<?= $_SERVER['PHP_SELF'] ?>" method="post">
            <input type="hidden" name="id" id="id" value="<?= $row['id'] ?>">
            <div class="guestbook_controls">
                <label for="name">Name:</label>
                <input name="name" id="name" value="<?= $row['name'] ?>">
            </div>
            <div class="guestbook_controls">
                <label for="email">Email:</label>
                <input name="email" id="email" value="<?= $row['email'] ?>">
            </div>
            <div class="guestbook_controls">
                <input class="btn-submit" type="submit" name="submit">
                <input class="btn-reset" type="reset" name="reset" value="Start Over">
            </div>
        </form>
        <?php
    }

    function showLoginForm() {
        ?>
    <form name="login_form" id="login_form" action="<?=$_SERVER['PHP_SELF'] ?>" method="post">
            <div class="login_controls">
                <label for="username">Username</label>
                <input name="username" id="username">
            </div>
            <div class="login_controls">
                <label for="password">Password</label>
                <input name="password" id="password">
            </div>
            <div class="login_controls">
                <label for="comment">comment</label>
                <textarea name="comment" id="comment"></textarea>
            </div>
        </form><?php
    }

    function showRegistrationForm() {
        ?>
    <form name="registration_form" id="registration_form" action="<?=$_SERVER['PHP_SELF'] ?>" method="post">
            <div class="registration_controls">
                <label for="username">Username</label>
                <input name="username" id="username">
            </div>
            <div class="registration_controls">
                <label for="password">Password</label>
                <input name="password" id="password">
            </div>
            <div class="registration_controls">
                <label for="comment">comment</label>
                <textarea name="comment" id="comment"></textarea>
            </div>
        </form><?php
    }
}