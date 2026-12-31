<?php

/*
 * Told by the owner on December 31, 2026 (Laravel Course is Dollar Bull, a client project), and read in the code of the
 * project. The screens were made on a local copy with invented sample data. No numbers of the client are repeated here.
 */

return [
    'headline' => 'Course Platform for a Trading School',
    'intro' => 'Dollar Bull University teaches trading online. Students enroll, pay, wait for approval and watch their lessons on the website, where the videos are protected against copying and sharing.',
    'chips' => [
        ['title' => 'Protected Videos', 'text' => 'No Download Link'],
        ['title' => 'Name in the Video', 'text' => 'Always Moving'],
        ['title' => 'Live Classes', 'text' => 'With Chat'],
    ],
    'client' => 'Dollar Bull University, an online school for trading',
    'overview' => "Dollar Bull University sells courses about trading. For a school like this the videos are the product. When one student downloads a course and puts it in a chat group, nobody has to pay for it any more.\n\nSo the most important part of the work was not the course page. It was the question of who may watch, for how long, and what happens when somebody tries to record.",
    'points' => [
        ['title' => 'Only approved students', 'text' => 'The team checks each payment before a course opens.'],
        ['title' => 'Links that run out', 'text' => 'A copied video address does not work without the login, and it ends after a few hours.'],
        ['title' => 'A recording has a name on it', 'text' => 'The name and email of the student stand in the picture.'],
    ],
    'problem_title' => 'A Course Is Copied in One Evening.',
    'problem_text' => 'A normal video player hands the file to everybody who knows where to click. For a paid course, that is the end of the business.',
    'problems' => [
        ['title' => 'Download and Share', 'text' => 'With an open file address, one student is enough to give a course to everybody.'],
        ['title' => 'Screen Recording', 'text' => 'No website can stop every recording, for example a second phone in front of the screen.'],
        ['title' => 'Payment by Screenshot', 'text' => 'Students send a picture of their payment, and somebody has to check it.'],
    ],
    'solution_title' => 'Make Copying Hard, and Easy to Trace.',
    'solution_text' => 'The video files are not in the public part of the server. Each lesson plays through a signed link for one approved student. When the student leaves the window, the video stops and the picture gets blurred. The name in the picture changes its place every few seconds, so it is hard to cut out.',
    'steps' => [
        ['title' => 'Choose a Course', 'text' => 'By level, length and price.'],
        ['title' => 'Enroll and Pay', 'text' => 'The form takes the details and the proof of payment.'],
        ['title' => 'Confirm Payment', 'text' => 'The team approves or rejects it in the admin area.'],
        ['title' => 'Watch Lessons', 'text' => 'With the own login, lesson by lesson.'],
        ['title' => 'Join Live Classes', 'text' => 'Video from the teacher, questions in the chat.'],
    ],
    'parts_title' => 'What Is Inside.',
    'parts_text' => 'What students see, and what the team of the school works with.',
    'parts' => [
        ['title' => 'Secure Lesson Player', 'text' => 'No download button and no right-click menu; Stops and blurs outside the window; Name, email and time in the picture'],
        ['title' => 'Signed Video Links', 'text' => 'Files stay in private storage; Login and approval are checked for each lesson; Links end after a few hours'],
        ['title' => 'Upload of Large Videos', 'text' => 'Sent to the server in small pieces; Goes on after a broken connection'],
        ['title' => 'Live Class With Chat', 'text' => 'Camera and microphone of the teacher in the browser; Messages arrive at once; Only for approved students'],
        ['title' => 'Payment Review', 'text' => 'Course, premium group and live class requests; Approve or reject with one click'],
        ['title' => 'Content Pages', 'text' => 'Blog and home page slider; The team changes them without a developer'],
    ],
    'gallery_text' => 'Screens of the platform on a test copy. All names and courses in the pictures are samples.',
    'for' => 'for my online school',
    'seo_title' => 'Course Platform With Protected Videos: Case Study | Ahsan Nawaz',
    'seo_text' => 'A Laravel course platform for a trading school: videos that cannot be downloaded with a click, student name in the picture, live classes and payment review.',
];
