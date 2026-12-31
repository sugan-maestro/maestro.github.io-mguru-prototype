<?php
// The boxes in each form: name, rules and the message shown when one needs correcting.
return [
    'question' => [
        'name' => ['label' => 'Name', 'type' => 'text', 'required' => true, 'max' => 100, 'msg' => 'Enter your name.', 'options' => []],
        'number' => ['label' => 'Phone or WhatsApp number', 'type' => 'tel', 'required' => true, 'max' => 20, 'msg' => 'Enter a 10-digit mobile number.', 'options' => []],
        'email' => ['label' => 'Email address', 'type' => 'email', 'required' => false, 'max' => 150, 'msg' => 'Enter an email address like name@example.com.', 'options' => []],
        'message' => ['label' => 'Your question', 'type' => 'textarea', 'required' => true, 'max' => 3000, 'msg' => 'Write your question.', 'options' => []],
        'callchoice' => ['label' => 'Reply by', 'type' => 'radio', 'required' => true, 'max' => 20, 'msg' => 'Choose how we should reply.', 'options' => ['Phone', 'Email']],
    ],
    'application' => [
        'name' => ['label' => 'Full name', 'type' => 'text', 'required' => true, 'max' => 100, 'msg' => 'Enter your full name.', 'options' => []],
        'number' => ['label' => 'Phone or WhatsApp number', 'type' => 'tel', 'required' => true, 'max' => 20, 'msg' => 'Enter a 10-digit mobile number.', 'options' => []],
        'email' => ['label' => 'Email address', 'type' => 'email', 'required' => true, 'max' => 150, 'msg' => 'Enter an email address like name@example.com.', 'options' => []],
        'qualification' => ['label' => 'Qualification', 'type' => 'select', 'required' => true, 'max' => 60, 'msg' => 'Choose your qualification.', 'options' => ['BE / BTech graduate', 'Diploma graduate', 'Final-semester BE / BTech student', 'Final-semester diploma student', 'Other']],
        'branch' => ['label' => 'Branch', 'type' => 'select', 'required' => true, 'max' => 60, 'msg' => 'Choose your branch.', 'options' => ['EEE', 'ECE', 'EIE', 'Mechatronics', 'Mechanical', 'CSE / IT', 'Other']],
        'passing_year' => ['label' => 'Year of passing', 'type' => 'select', 'required' => false, 'max' => 60, 'msg' => 'Choose from the list.', 'options' => ['2027', '2026', '2025', '2024', '2023 or earlier']],
        'city' => ['label' => 'City', 'type' => 'text', 'required' => false, 'max' => 80, 'msg' => '', 'options' => []],
        'message' => ['label' => 'Anything you want to tell us?', 'type' => 'textarea', 'required' => false, 'max' => 3000, 'msg' => '', 'options' => []],
    ],
];
