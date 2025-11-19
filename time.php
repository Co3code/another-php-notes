<?php
    // the date function
    /*
d - Represent day of the month; two digits with leading zeros (01 or 31)
D - Represent day of the week in text as an abbreviation (Mon to Sun)
m - Represent month in numbers with leading zeros (01 or 12)
M - Represent month in text, abbreviated (Jan to Dec)
y - Represent year in two digits (08 or 14)
Y - Represent year in four digits (2008 or 2014) */

    //The parts of the date can be separated by inserting other characters, like hyphens (-), dots (.), slashes (/), or spaces to add additional visual formatting.

    $today1 = date("d/n/Y");
    $today2 = date("d-n-Y");
    $today3 = date("d.n.Y");

    echo $today1 . "<br>";
    echo $today2 . "<br>";
    echo $today3 . "<br>";

    // u can also shortcut by calling echo
    echo date("d.n.Y") . "<br>";

    /* 
h - Represent hour in 12-hour format with leading zeros (01 to 12)
H - Represent hour in in 24-hour format with leading zeros (00 to 23)
i - Represent minutes with leading zeros (00 to 59)
s - Represent seconds with leading zeros (00 to 59)
a - Represent lowercase ante meridiem and post meridiem (am or pm)
A - Represent uppercase Ante meridiem and Post meridiem (AM or PM) */

    echo date("h:i:s:") . "<br>";

    echo date("F d, Y h:i:s A") . "<br>";
    echo date("h: i a ");

    // the time()function

    //$timestamp = time();
    $timestamp = 1763565676;
    echo "<br>";
    echo(date("F d, Y h:i:s", $timestamp)) . "<br>";

    //We can convert this timestamp to a human readable date through passing it to the previously introduce date() function.

    // the mktime()funtion
    //mktime(hour, minute, second, day, year)
    //example

    echo mktime(15, 20, 12, 5, 10, 2015) . "<br>";
    // the above of example produce the following output
    // (output)1431264012

    // get the weekday name of a particular date
    echo date('l', mktime(0, 0, 0, 4, 1, 2015)) . "<br>";
    //output day of the week 



    //mktime() function can also be used to find a particular date in future after a specific time period. As in the following example, which displays the date which falls on after 30 month from the current date?


    $futureDate = mktime(0, 0, 0, date("m")+30, date("d"), date("Y"));
 
    echo date("d/m/Y", $futureDate);

    ?>
