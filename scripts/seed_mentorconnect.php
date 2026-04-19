#!/usr/bin/env php
<?php

declare(strict_types=1);

use Kanboard\Core\Security\Role;
use Kanboard\Model\UserModel;
use Symfony\Contracts\EventDispatcher\Event;

if (php_sapi_name() !== 'cli') {
    fwrite(STDERR, "This script runs only from the command line.\n");
    exit(1);
}

require __DIR__.'/../app/common.php';
$container['dispatcher']->dispatch(new Event(), 'app.bootstrap');

$forceReset = in_array('--force-reset', $argv, true);

$usersSpec = array(
    'yash' => array(
        'username' => 'yash',
        'name' => 'Yash',
        'email' => 'yyash7379@gmail.com',
        'password' => '110273',
        'app_role' => Role::APP_USER,
        'project_role' => Role::PROJECT_MANAGER,
    ),
    'nishant' => array(
        'username' => 'nishant',
        'name' => 'Nishant',
        'email' => 'nishant2005@gmail.com',
        'password' => '110259',
        'app_role' => Role::APP_USER,
        'project_role' => Role::PROJECT_MEMBER,
    ),
    'dhaval' => array(
        'username' => 'dhaval',
        'name' => 'Dhaval',
        'email' => 'dhavakhandhadia@gmail.com',
        'password' => '110255',
        'app_role' => Role::APP_USER,
        'project_role' => Role::PROJECT_MEMBER,
    ),
    'fredrick' => array(
        'username' => 'fredrick',
        'name' => 'Fredrick',
        'email' => 'fredricknadar@gmail.com',
        'password' => '110262',
        'app_role' => Role::APP_USER,
        'project_role' => Role::PROJECT_MEMBER,
    ),
);

$projectName = 'MentorConnect - Student Mentoring Platform';

$columnSpec = array(
    array('title' => 'Backlog', 'limit' => 0),
    array('title' => 'To-Do', 'limit' => 5),
    array('title' => 'In Progress', 'limit' => 3),
    array('title' => 'Code Review', 'limit' => 2),
    array('title' => 'Testing / QA', 'limit' => 3),
    array('title' => 'Done', 'limit' => 0),
);

$swimlaneNames = array('Frontend', 'Backend', 'Integration', 'Testing');

$tasksSpec = array(
    array(
        'title' => 'User Registration & Login',
        'assignee' => 'yash',
        'swimlane' => 'Backend',
        'color_id' => 'red',
        'priority' => 2,
        'time_estimated' => 6,
        'score' => 3,
        'description' => "Implement user authentication system.\n\nIncludes:\n- User registration with validation\n- Login using email & password\n- Session management\n- Error handling",
        'subtasks' => array(
            'Design DB schema',
            'Implement API',
            'Add validation',
            'Test login',
        ),
    ),
    array(
        'title' => 'Student Profile Form',
        'assignee' => 'nishant',
        'swimlane' => 'Frontend',
        'color_id' => 'yellow',
        'priority' => 2,
        'time_estimated' => 5,
        'description' => "Create student profile form with required fields.\n\nIncludes:\n- Input fields (academic, personal)\n- Form validation\n- UI design",
    ),
    array(
        'title' => 'Mentor Assignment System',
        'assignee' => 'dhaval',
        'swimlane' => 'Backend',
        'color_id' => 'green',
        'priority' => 2,
        'description' => "Assign mentors to students based on criteria.\n\nIncludes:\n- Matching logic\n- Database mapping",
    ),
    array(
        'title' => 'Digital Counseling Form',
        'assignee' => 'nishant',
        'swimlane' => 'Frontend',
        'color_id' => 'blue',
        'priority' => 2,
        'description' => "Build counseling form interface with multiple fields.\n\nIncludes:\n- Form UI\n- Data submission\n- Validation",
    ),
    array(
        'title' => 'SWOT Evaluation',
        'assignee' => 'yash',
        'swimlane' => 'Backend',
        'color_id' => 'purple',
        'priority' => 1,
        'description' => "Implement SWOT evaluation logic.\n\nIncludes:\n- Strength, Weakness, Opportunity, Threat inputs\n- Storage and processing",
    ),
    array(
        'title' => 'Analytics Dashboard',
        'assignee' => 'nishant',
        'swimlane' => 'Frontend',
        'color_id' => 'blue',
        'priority' => 1,
        'description' => "Create dashboard for analytics visualization.\n\nIncludes:\n- Charts\n- User insights",
    ),
    array(
        'title' => 'Session History',
        'assignee' => 'dhaval',
        'swimlane' => 'Backend',
        'color_id' => 'amber',
        'priority' => 1,
        'description' => "Store and display mentoring session history.\n\nIncludes:\n- Data retrieval\n- Timeline view",
    ),
    array(
        'title' => 'Admin Panel',
        'assignee' => 'yash',
        'swimlane' => 'Backend',
        'color_id' => 'teal',
        'priority' => 2,
        'description' => "Admin controls for managing users and sessions.\n\nIncludes:\n- User management\n- System controls",
    ),
    array(
        'title' => 'Fix Login Validation Bug',
        'assignee' => 'dhaval',
        'swimlane' => 'Backend',
        'color_id' => 'grey',
        'priority' => 2,
        'description' => 'Fix issue where invalid login inputs are not handled properly.',
    ),
    array(
        'title' => 'Email Notification System',
        'assignee' => 'fredrick',
        'swimlane' => 'Integration',
        'color_id' => 'pink',
        'priority' => 1,
        'description' => "Setup email notifications for events.\n\nIncludes:\n- Trigger-based emails\n- Notification system",
    ),
);

$finalBoardOrder = array(
    'Backlog' => array(
        'Email Notification System',
        'Fix Login Validation Bug',
    ),
    'To-Do' => array(
        'SWOT Evaluation',
        'Analytics Dashboard',
    ),
    'In Progress' => array(
        'Digital Counseling Form',
        'Mentor Assignment System',
    ),
    'Code Review' => array(
        'Student Profile Form',
    ),
    'Testing / QA' => array(
        'User Registration & Login',
    ),
    'Done' => array(
        'Admin Panel',
        'Session History',
    ),
);

/** @var UserModel $userModel */
$userModel = $container['userModel'];
$projectModel = $container['projectModel'];
$projectUserRoleModel = $container['projectUserRoleModel'];
$columnModel = $container['columnModel'];
$swimlaneModel = $container['swimlaneModel'];
$taskCreationModel = $container['taskCreationModel'];
$taskPositionModel = $container['taskPositionModel'];
$subtaskModel = $container['subtaskModel'];

try {
    $userIds = array();

    foreach ($usersSpec as $key => $user) {
        $existing = $userModel->getByUsername($user['username']);

        $values = array(
            'username' => $user['username'],
            'name' => $user['name'],
            'email' => $user['email'],
            'password' => $user['password'],
            'role' => $user['app_role'],
            'is_active' => 1,
        );

        if (! empty($existing)) {
            $values['id'] = (int) $existing['id'];
            if (! $userModel->update($values)) {
                throw new RuntimeException('Unable to update user: '.$user['username']);
            }
            $userIds[$key] = (int) $existing['id'];
        } else {
            $id = $userModel->create($values);
            if ($id === false || (int) $id <= 0) {
                throw new RuntimeException('Unable to create user: '.$user['username']);
            }
            $userIds[$key] = (int) $id;
        }
    }

    $existingProject = $projectModel->getByName($projectName);
    if (! empty($existingProject)) {
        if (! $forceReset) {
            throw new RuntimeException(
                'Project "'.$projectName.'" already exists. Re-run with --force-reset to replace it with exact seed data.'
            );
        }

        if (! $projectModel->remove((int) $existingProject['id'])) {
            throw new RuntimeException('Unable to remove existing project before reseed.');
        }
    }

    $projectId = $projectModel->create(
        array(
            'name' => $projectName,
            'is_private' => 1,
        ),
        $userIds['yash'],
        true
    );

    if (! $projectId) {
        throw new RuntimeException('Unable to create project.');
    }

    foreach ($usersSpec as $key => $user) {
        if ($key === 'yash') {
            continue;
        }

        if (! $projectUserRoleModel->addUser($projectId, $userIds[$key], $user['project_role'])) {
            throw new RuntimeException('Unable to add user '.$user['username'].' to project.');
        }
    }

    foreach ($columnModel->getAll($projectId) as $column) {
        if (! $columnModel->remove((int) $column['id'])) {
            throw new RuntimeException('Unable to clear default columns.');
        }
    }

    $columnIds = array();
    foreach ($columnSpec as $column) {
        $columnId = $columnModel->create($projectId, $column['title'], $column['limit']);
        if ($columnId === false || (int) $columnId <= 0) {
            throw new RuntimeException('Unable to create column: '.$column['title']);
        }
        $columnIds[$column['title']] = (int) $columnId;
    }

    $existingSwimlanes = $swimlaneModel->getAll($projectId);
    if (empty($existingSwimlanes)) {
        throw new RuntimeException('Project has no default swimlane to initialize from.');
    }

    $firstSwimlaneId = (int) $existingSwimlanes[0]['id'];
    if (! $swimlaneModel->update($firstSwimlaneId, array('name' => $swimlaneNames[0], 'task_limit' => 0))) {
        throw new RuntimeException('Unable to initialize first swimlane.');
    }

    for ($i = 1; $i < count($swimlaneNames); $i++) {
        $created = $swimlaneModel->create($projectId, $swimlaneNames[$i]);
        if ($created === false || (int) $created <= 0) {
            throw new RuntimeException('Unable to create swimlane: '.$swimlaneNames[$i]);
        }
    }

    $swimlaneIds = array();
    foreach ($swimlaneNames as $name) {
        $id = $swimlaneModel->getIdByName($projectId, $name);
        if ($id <= 0) {
            throw new RuntimeException('Unable to resolve swimlane id for '.$name);
        }
        $swimlaneIds[$name] = (int) $id;
    }

    $taskIdsByTitle = array();
    $taskSwimlaneByTitle = array();

    foreach ($tasksSpec as $task) {
        $taskId = $taskCreationModel->create(array(
            'project_id' => $projectId,
            'title' => $task['title'],
            'description' => $task['description'],
            'owner_id' => $userIds[$task['assignee']],
            'creator_id' => $userIds['yash'],
            'column_id' => $columnIds['Backlog'],
            'swimlane_id' => $swimlaneIds[$task['swimlane']],
            'color_id' => isset($task['color_id']) ? $task['color_id'] : 'yellow',
            'priority' => $task['priority'],
            'time_estimated' => isset($task['time_estimated']) ? $task['time_estimated'] : 0,
            'score' => isset($task['score']) ? $task['score'] : 0,
        ));

        if ($taskId <= 0) {
            throw new RuntimeException('Unable to create task: '.$task['title']);
        }

        $taskIdsByTitle[$task['title']] = (int) $taskId;
        $taskSwimlaneByTitle[$task['title']] = (int) $swimlaneIds[$task['swimlane']];

        if (! empty($task['subtasks'])) {
            foreach ($task['subtasks'] as $subtaskTitle) {
                $subtaskId = $subtaskModel->create(array(
                    'task_id' => (int) $taskId,
                    'title' => $subtaskTitle,
                    'user_id' => $userIds[$task['assignee']],
                ));

                if ($subtaskId === false || (int) $subtaskId <= 0) {
                    throw new RuntimeException('Unable to create subtask "'.$subtaskTitle.'" for task "'.$task['title'].'".');
                }
            }
        }
    }

    foreach ($finalBoardOrder as $columnTitle => $taskTitles) {
        foreach ($taskTitles as $taskTitle) {
            if (empty($taskIdsByTitle[$taskTitle])) {
                throw new RuntimeException('Task not found for movement: '.$taskTitle);
            }

            $moved = $taskPositionModel->moveBottom(
                $projectId,
                $taskIdsByTitle[$taskTitle],
                $taskSwimlaneByTitle[$taskTitle],
                $columnIds[$columnTitle]
            );

            if (! $moved) {
                throw new RuntimeException('Unable to move task "'.$taskTitle.'" to column "'.$columnTitle.'".');
            }
        }
    }

    echo "MentorConnect seed completed successfully.\n";
    echo "Project ID: ".$projectId."\n";
    echo "Users updated/created: ".implode(', ', array_map(function ($user) {
        return $user['username'];
    }, $usersSpec))."\n";
    echo "Note: 'Fix Login Validation Bug' is kept in Backlog because it was not listed in the final placement table.\n";
    echo "Run complete.\n";
} catch (Throwable $e) {
    fwrite(STDERR, 'Seed failed: '.$e->getMessage()."\n");
    exit(1);
}
