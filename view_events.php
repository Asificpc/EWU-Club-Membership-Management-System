<?php

session_start();




if (!isset($_SESSION['user'])) {

    header("Location: login.php");

    exit();

}




include 'db_conn.php';




$isAdmin = (

    isset($_SESSION['role']) &&

    strtolower($_SESSION['role']) === 'admin'

);




$sql = "SELECT * FROM Event";

$result = $conn->query($sql);

?>




<!DOCTYPE html>

<html>

<head>

    <title>View Events</title>

</head>

<body>




<h2>Event List</h2>




<table border="1" cellpadding="10">

    <tr>

        <th>Event ID</th>

        <th>Club ID</th>

        <th>Event Name</th>

        <th>Event Date</th>

        <th>Venue</th>

        <th>Description</th>




        <?php if ($isAdmin) { ?>

            <th>Action</th>

        <?php } ?>

    </tr>




    <?php

    if ($result && $result->num_rows > 0) {

        while ($row = $result->fetch_assoc()) {

            echo "<tr>

                    <td>" . htmlspecialchars($row['event_id']) . "</td>

                    <td>" . htmlspecialchars($row['club_id']) . "</td>

                    <td>" . htmlspecialchars($row['event_name']) . "</td>

                    <td>" . htmlspecialchars($row['event_date']) . "</td>

                    <td>" . htmlspecialchars($row['venue']) . "</td>

                    <td>" . htmlspecialchars($row['description']) . "</td>";




            if ($isAdmin) {

                echo "<td>

                        <a href='edit_event.php?id=" .

                        urlencode($row['event_id']) . "'>Edit</a>

                        |

                        <a href='delete_event.php?id=" .

                        urlencode($row['event_id']) . "'

                        onclick=\"return confirm('Are you sure you want to delete this event?');\">

                        Delete</a>

                      </td>";

            }




            echo "</tr>";

        }

    } else {

        $colspan = $isAdmin ? 7 : 6;

        echo "<tr><td colspan='$colspan'>No Events Found</td></tr>";

    }

    ?>

</table>




<br><br>




<?php if ($isAdmin) { ?>

<a href="add_event.php">Add Event</a> |

<a href="view_documentation.php">Event Documentation</a>

<?php } ?>



<a href="logout.php">Logout</a>




</body>

</html>