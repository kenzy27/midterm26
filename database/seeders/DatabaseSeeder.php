<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $roles = [
            'admin' => ['manage_roles', 'manage_librarians', 'view_members', 'manage_books'],
            'librarian' => ['view_members', 'manage_books'],
            'member' => ['browse_books', 'borrow_books', 'view_profile'],
        ];

        foreach ($roles as $name => $permissions) {
            Role::updateOrCreate(
                ['name' => $name],
                ['permissions' => $permissions],
            );
        }

        User::updateOrCreate([
            'username' => 'admin',
        ], [
            'name' => 'System Admin',
            'email' => 'admin@example.com',
            'password' => 'Password@123',
            'role_id' => Role::where('name', 'admin')->value('id'),
        ]);

        User::updateOrCreate([
            'username' => 'librarian',
        ], [
            'name' => 'Main Librarian',
            'email' => 'librarian@example.com',
            'password' => 'Password@123',
            'role_id' => Role::where('name', 'librarian')->value('id'),
        ]);

        User::updateOrCreate([
            'username' => 'member',
        ], [
            'name' => 'Member Account',
            'email' => 'member@example.com',
            'password' => 'Password@123',
            'role_id' => Role::where('name', 'member')->value('id'),
        ]);

        Book::updateOrCreate([
            'isbn' => '9780132350884',
        ], [
            'title' => 'Clean Code',
            'author' => 'Robert C. Martin',
            'copies' => 4,
        ]);

        Book::updateOrCreate([
            'isbn' => '9781491950357',
        ], [
            'title' => 'Designing Data-Intensive Applications',
            'author' => 'Martin Kleppmann',
            'copies' => 2,
        ]);

        Book::updateOrCreate([
            'isbn' => '9781617294136',
        ], [
            'title' => 'Laravel in Action',
            'author' => 'Matt Stauffer',
            'copies' => 1,
        ]);
    }
}
