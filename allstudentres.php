<html>
<head>
<title>Result of search for students taking a course</title>
</head>
<body>
<h1>Result of search for students taking a course</h1>
<?php
    $dbconn = pg_connect("host=tr01") or die('Could not connect: '. pg_last_error());

    $result = pg_prepare($dbconn, 'my_query', 'SELECT s.sname, e.dname, e.grade FROM student s, enroll e WHERE s.sid = e.sid AND e.cno = $1') or die('Query preparation failed: '. pg_last_error());

    $result = pg_execute($dbconn, 'my_query', array($_POST['cno'])) or die('Query execution failed: '. pg_last_error);

    $nrows = pg_numrows($result);
    if($nrows != 0)
    {
        print "<p>Data for course number:". $_POST['cno'];
        print "<table border = 2><tr><th>Student Name<th>Department<th>Grade\n";
        for($j=0;$j<$nrows;$j++)
            {
                $row = pg_fetch_array($result);
                print "<tr><td>". $row["sname"];
                print "<td>". $row["dname"];
                print "<td>". $row["grade"];
                print "\n";
            }
            print "</table>\n";
    }
    else print "<p> No Entry for ". $_POST['studentid'];
    pg_close($dbconn);
?>
</p>
</body>
</html>