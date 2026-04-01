<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * OopDemo library
 *
 * This file is added to clearly demonstrate core OOP concepts
 * inside your EVSU Enrollment System codebase.
 *
 * Concepts shown here:
 * 1. Class                       -> abstract class PortalUser, class StudentPortalUser, FacultyPortalUser
 * 2. Object                      -> created via OopDemo::createDemoUsers()
 * 3. Encapsulation               -> protected/private properties with getters
 * 4. Abstraction                 -> abstract class PortalUser with abstract getDashboardRoute()
 * 5. Inheritance                 -> StudentPortalUser extends PortalUser, FacultyPortalUser extends PortalUser
 * 6. Polymorphism                -> different implementations of getDashboardRoute()
 * 7. Interface / Message passing -> CanAccessModule interface + sendNotification() usage
 */

interface CanAccessModule
{
    public function canAccess(string $module): bool;
}

abstract class PortalUser implements CanAccessModule
{
    // Encapsulated properties (not directly public)
    protected string $name;
    protected string $email;
    protected string $role;

    public function __construct(string $name, string $email, string $role)
    {
        $this->name  = $name;
        $this->email = $email;
        $this->role  = $role;
    }

    // Simple getters to expose selected data
    public function getName(): string
    {
        return $this->name;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getRole(): string
    {
        return $this->role;
    }

    // Abstraction / Polymorphism: each child decides dashboard route
    abstract public function getDashboardRoute(): string;

    // Shared helper illustrating message passing between objects
    public function sendNotification(string $message): string
    {
        // In a real system this might call an Email/SMS service.
        // Here we just return the composed string.
        return sprintf(
            'Notify %s (%s): %s',
            $this->getName(),
            $this->getEmail(),
            $message
        );
    }
}

class StudentPortalUser extends PortalUser
{
    public function __construct(string $name, string $email)
    {
        parent::__construct($name, $email, 'STUDENT');
    }

    public function getDashboardRoute(): string
    {
        return 'student/dashboard';
    }

    public function canAccess(string $module): bool
    {
        // Example permissions for demo purposes
        return in_array($module, ['grades', 'enrollment', 'ledger', 'clearance'], true);
    }
}

class FacultyPortalUser extends PortalUser
{
    public function __construct(string $name, string $email)
    {
        parent::__construct($name, $email, 'FACULTY');
    }

    public function getDashboardRoute(): string
    {
        return 'faculty/dashboard';
    }

    public function canAccess(string $module): bool
    {
        return in_array($module, ['grades', 'course_management', 'clearance'], true);
    }
}

/**
 * Helper class that can be loaded as a CodeIgniter library:
 *
 *   $this->load->library('OopDemo');
 *   $examples = $this->oopdemo->createDemoUsers();
 */
class OopDemo
{
    /**
     * Create a couple of demo objects and return structured info
     * that a controller/view could display if needed.
     */
    public function createDemoUsers(): array
    {
        $student = new StudentPortalUser('Demo Student', 'student@example.com');
        $faculty = new FacultyPortalUser('Demo Faculty', 'faculty@example.com');

        return [
            [
                'name'           => $student->getName(),
                'role'           => $student->getRole(),
                'dashboard'      => $student->getDashboardRoute(),
                'can_access_grades' => $student->canAccess('grades'),
                'notification'   => $student->sendNotification('Welcome to the EVSU Dulag student portal!'),
            ],
            [
                'name'           => $faculty->getName(),
                'role'           => $faculty->getRole(),
                'dashboard'      => $faculty->getDashboardRoute(),
                'can_access_grades' => $faculty->canAccess('grades'),
                'notification'   => $faculty->sendNotification('Faculty portal has been updated.'),
            ],
        ];
    }
}

