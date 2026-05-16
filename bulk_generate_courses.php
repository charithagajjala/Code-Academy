<?php

require_once "db.php";

function insertTopics($conn, $course_id, $topics, $language, $section_ids){
    
    $lessons_per_section = ceil(count($topics) / count($section_ids));
    
    foreach($topics as $index => $topic){
        $section_index = floor($index / $lessons_per_section);
        $section_id = $section_ids[$section_index] ?? end($section_ids);

        $premium = ($index > 10) ? 1 : 0;
        $content = "$topic\n\n$language Tutorial - $topic\n\nThis topic explains $topic in $language.\n\nExample:\n\n";

        if($language == "C") $content .= "#include <stdio.h>\nint main(){\n    printf(\"Example of $topic in C\");\n    return 0;\n}";
        if($language == "Java") $content .= "public class Main {\n    public static void main(String[] args){\n        System.out.println(\"Example of $topic in Java\");\n    }\n}";
        if($language == "C++") $content .= "#include <iostream>\nusing namespace std;\nint main(){\n    cout << \"Example of $topic in C++\";\n    return 0;\n}";
        if($language == "Python") $content .= "print(\"Example of $topic in Python\")";

        $stmt = $conn->prepare("INSERT INTO lessons (course_id, section_id, title, content, is_premium) VALUES (?,?,?,?,?)");
        $stmt->bind_param("iissi", $course_id, $section_id, $topic, $content, $premium);
        $stmt->execute();
    }
}
$c_topics = [
"C HOME","C Intro","C Get Started","C Syntax","C Output","C Comments",
"C Variables","C Data Types","C Type Conversion","C Constants","C Operators",
"C If Else","C Switch","C While Loop","C For Loop","C Arrays","C Strings",
"C Pointers","C Functions","C Structures","C Files","C Memory Management",
"C Debugging","C Macros","C Projects"
];

/* ================= JAVA ================= */
$java_topics = [
"Java HOME","Java Intro","Java Get Started","Java Syntax","Java Output",
"Java Variables","Java Data Types","Java Type Casting","Java Operators",
"Java If Else","Java Switch","Java Loops","Java Methods","Java Classes",
"Java OOP","Java Inheritance","Java Polymorphism","Java Exceptions",
"Java File Handling","Java Collections","Java Threads","Java Lambda",
"Java Projects","Java Interview Q&A"
];

/* ================= C++ ================= */
$cpp_topics = [
"C++ HOME","C++ Intro","C++ Syntax","C++ Variables","C++ Data Types",
"C++ Operators","C++ If Else","C++ Loops","C++ Functions","C++ Classes",
"C++ Inheritance","C++ Polymorphism","C++ Templates","C++ STL",
"C++ File Handling","C++ Memory Management","C++ Exceptions",
"C++ Algorithms","C++ Projects"
];

/* ================= PYTHON ================= */
$python_topics = [
"Python HOME","Python Intro","Python Syntax","Python Variables",
"Python Data Types","Python If Else","Python Loops","Python Functions",
"Python Classes","Python OOP","Python Lists","Python Dictionaries",
"Python File Handling","Python Exceptions","Python Modules",
"Python NumPy","Python Pandas","Python Machine Learning",
"Python Projects","Python Interview Q&A"
];
$conn->query("SET FOREIGN_KEY_CHECKS = 0");
$conn->query("TRUNCATE TABLE lessons");
$conn->query("SET FOREIGN_KEY_CHECKS = 1");

insertTopics($conn, 1, $c_topics, "C", [1, 2, 3]);
insertTopics($conn, 3, $java_topics, "Java", [6, 7]);
insertTopics($conn, 2, $cpp_topics, "C++", [4, 5]);
insertTopics($conn, 4, $python_topics, "Python", [8, 9]);

echo "All Topics Inserted Successfully!";
?>