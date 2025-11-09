<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\Form;
use App\Models\FormEntry;
use App\Models\FormEntryValue;
use App\Models\FormField;
use App\Models\FormPermission;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DummyDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Users
        $admin = User::firstOrCreate(
            ['email' => 'admin@spreadsheet.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]
        );

        $user1 = User::firstOrCreate(
            ['email' => 'john@example.com'],
            [
                'name' => 'John Doe',
                'password' => Hash::make('password123'),
                'role' => 'user',
            ]
        );

        $user2 = User::firstOrCreate(
            ['email' => 'jane@example.com'],
            [
                'name' => 'Jane Smith',
                'password' => Hash::make('password123'),
                'role' => 'user',
            ]
        );

        $user3 = User::firstOrCreate(
            ['email' => 'bob@example.com'],
            [
                'name' => 'Bob Johnson',
                'password' => Hash::make('password123'),
                'role' => 'user',
            ]
        );

        // Create Form 1: Employee Information
        $form1 = Form::firstOrCreate(
            ['name' => 'Employee Information'],
            [
                'description' => 'Track employee details and information',
                'created_by' => $admin->id,
            ]
        );

        // Add fields to Form 1
        $form1Fields = [
            ['name' => 'employee_name', 'label' => 'Employee Name', 'type' => 'text', 'required' => true, 'order' => 1],
            ['name' => 'email', 'label' => 'Email Address', 'type' => 'email', 'required' => true, 'order' => 2],
            ['name' => 'phone', 'label' => 'Phone Number', 'type' => 'text', 'required' => false, 'order' => 3],
            ['name' => 'department', 'label' => 'Department', 'type' => 'dropdown', 'options' => ['IT', 'HR', 'Sales', 'Marketing', 'Finance'], 'required' => true, 'order' => 4],
            ['name' => 'hire_date', 'label' => 'Hire Date', 'type' => 'date', 'required' => true, 'order' => 5],
            ['name' => 'salary', 'label' => 'Salary', 'type' => 'number', 'required' => false, 'order' => 6],
            ['name' => 'active', 'label' => 'Active Employee', 'type' => 'checkbox', 'required' => false, 'order' => 7],
        ];

        foreach ($form1Fields as $fieldData) {
            FormField::firstOrCreate(
                [
                    'form_id' => $form1->id,
                    'name' => $fieldData['name']
                ],
                [
                    'label' => $fieldData['label'],
                    'type' => $fieldData['type'],
                    'options' => $fieldData['options'] ?? null,
                    'required' => $fieldData['required'],
                    'order' => $fieldData['order'],
                ]
            );
        }

        // Create entries for Form 1
        $form1Entries = [
            ['John Doe', 'john.doe@company.com', '555-0101', 'IT', '2023-01-15', '75000', '1'],
            ['Jane Smith', 'jane.smith@company.com', '555-0102', 'HR', '2023-02-20', '65000', '1'],
            ['Bob Johnson', 'bob.johnson@company.com', '555-0103', 'Sales', '2022-11-10', '70000', '1'],
            ['Alice Brown', 'alice.brown@company.com', '555-0104', 'Marketing', '2023-03-05', '68000', '1'],
            ['Charlie Wilson', 'charlie.wilson@company.com', '555-0105', 'Finance', '2022-09-01', '72000', '1'],
        ];

        foreach ($form1Entries as $entryData) {
            $entry = FormEntry::create([
                'form_id' => $form1->id,
                'created_by' => $admin->id,
            ]);

            $fields = $form1->fields()->orderBy('order')->get();
            foreach ($fields as $index => $field) {
                FormEntryValue::create([
                    'entry_id' => $entry->id,
                    'field_id' => $field->id,
                    'value' => $entryData[$index] ?? '',
                ]);
            }
        }

        // Create Form 2: Product Inventory
        $form2 = Form::firstOrCreate(
            ['name' => 'Product Inventory'],
            [
                'description' => 'Track product stock and inventory',
                'created_by' => $admin->id,
            ]
        );

        $form2Fields = [
            ['name' => 'product_name', 'label' => 'Product Name', 'type' => 'text', 'required' => true, 'order' => 1],
            ['name' => 'sku', 'label' => 'SKU', 'type' => 'text', 'required' => true, 'order' => 2],
            ['name' => 'category', 'label' => 'Category', 'type' => 'dropdown', 'options' => ['Electronics', 'Clothing', 'Food', 'Books', 'Toys'], 'required' => true, 'order' => 3],
            ['name' => 'quantity', 'label' => 'Quantity in Stock', 'type' => 'number', 'required' => true, 'order' => 4],
            ['name' => 'price', 'label' => 'Price', 'type' => 'number', 'required' => true, 'order' => 5],
            ['name' => 'description', 'label' => 'Description', 'type' => 'textarea', 'required' => false, 'order' => 6],
            ['name' => 'in_stock', 'label' => 'In Stock', 'type' => 'checkbox', 'required' => false, 'order' => 7],
        ];

        foreach ($form2Fields as $fieldData) {
            FormField::firstOrCreate(
                [
                    'form_id' => $form2->id,
                    'name' => $fieldData['name']
                ],
                [
                    'label' => $fieldData['label'],
                    'type' => $fieldData['type'],
                    'options' => $fieldData['options'] ?? null,
                    'required' => $fieldData['required'],
                    'order' => $fieldData['order'],
                ]
            );
        }

        // Create entries for Form 2
        $form2Entries = [
            ['Laptop Pro 15', 'LAP-001', 'Electronics', '25', '1299.99', 'High-performance laptop for professionals', '1'],
            ['Cotton T-Shirt', 'CLO-101', 'Clothing', '150', '19.99', '100% cotton comfortable t-shirt', '1'],
            ['Organic Coffee', 'FOO-201', 'Food', '80', '12.99', 'Premium organic coffee beans', '1'],
            ['Programming Guide', 'BOO-301', 'Books', '45', '29.99', 'Complete guide to programming', '1'],
            ['Robot Toy', 'TOY-401', 'Toys', '30', '49.99', 'Interactive robot toy for kids', '1'],
        ];

        foreach ($form2Entries as $entryData) {
            $entry = FormEntry::create([
                'form_id' => $form2->id,
                'created_by' => $user1->id,
            ]);

            $fields = $form2->fields()->orderBy('order')->get();
            foreach ($fields as $index => $field) {
                FormEntryValue::create([
                    'entry_id' => $entry->id,
                    'field_id' => $field->id,
                    'value' => $entryData[$index] ?? '',
                ]);
            }
        }

        // Create Form 3: Customer Feedback
        $form3 = Form::firstOrCreate(
            ['name' => 'Customer Feedback'],
            [
                'description' => 'Collect and track customer feedback',
                'created_by' => $user1->id,
            ]
        );

        $form3Fields = [
            ['name' => 'customer_name', 'label' => 'Customer Name', 'type' => 'text', 'required' => true, 'order' => 1],
            ['name' => 'customer_email', 'label' => 'Email', 'type' => 'email', 'required' => true, 'order' => 2],
            ['name' => 'rating', 'label' => 'Rating', 'type' => 'dropdown', 'options' => ['1 - Poor', '2 - Fair', '3 - Good', '4 - Very Good', '5 - Excellent'], 'required' => true, 'order' => 3],
            ['name' => 'feedback', 'label' => 'Feedback', 'type' => 'textarea', 'required' => false, 'order' => 4],
            ['name' => 'date', 'label' => 'Date', 'type' => 'date', 'required' => true, 'order' => 5],
            ['name' => 'contact_me', 'label' => 'Contact Me', 'type' => 'checkbox', 'required' => false, 'order' => 6],
        ];

        foreach ($form3Fields as $fieldData) {
            FormField::firstOrCreate(
                [
                    'form_id' => $form3->id,
                    'name' => $fieldData['name']
                ],
                [
                    'label' => $fieldData['label'],
                    'type' => $fieldData['type'],
                    'options' => $fieldData['options'] ?? null,
                    'required' => $fieldData['required'],
                    'order' => $fieldData['order'],
                ]
            );
        }

        // Create entries for Form 3
        $form3Entries = [
            ['Sarah Connor', 'sarah@example.com', '5 - Excellent', 'Great service! Very satisfied.', '2024-01-15', '1'],
            ['Mike Taylor', 'mike@example.com', '4 - Very Good', 'Good experience overall.', '2024-01-20', '0'],
            ['Emily Davis', 'emily@example.com', '3 - Good', 'Could be better, but acceptable.', '2024-02-01', '1'],
        ];

        foreach ($form3Entries as $entryData) {
            $entry = FormEntry::create([
                'form_id' => $form3->id,
                'created_by' => $user2->id,
            ]);

            $fields = $form3->fields()->orderBy('order')->get();
            foreach ($fields as $index => $field) {
                FormEntryValue::create([
                    'entry_id' => $entry->id,
                    'field_id' => $field->id,
                    'value' => $entryData[$index] ?? '',
                ]);
            }
        }

        // Assign Permissions
        // User1 can view and add to Form 1
        FormPermission::firstOrCreate(
            [
                'form_id' => $form1->id,
                'user_id' => $user1->id,
            ],
            [
                'can_view' => true,
                'can_add' => true,
                'can_edit' => false,
                'can_delete' => false,
            ]
        );

        // User2 can view, add, and edit Form 1
        FormPermission::firstOrCreate(
            [
                'form_id' => $form1->id,
                'user_id' => $user2->id,
            ],
            [
                'can_view' => true,
                'can_add' => true,
                'can_edit' => true,
                'can_delete' => false,
            ]
        );

        // User3 can only view Form 2
        FormPermission::firstOrCreate(
            [
                'form_id' => $form2->id,
                'user_id' => $user3->id,
            ],
            [
                'can_view' => true,
                'can_add' => false,
                'can_edit' => false,
                'can_delete' => false,
            ]
        );

        // User1 can fully manage Form 3 (they created it)
        // User2 can view and add to Form 3
        FormPermission::firstOrCreate(
            [
                'form_id' => $form3->id,
                'user_id' => $user2->id,
            ],
            [
                'can_view' => true,
                'can_add' => true,
                'can_edit' => false,
                'can_delete' => false,
            ]
        );

        $this->command->info('✅ Dummy data created successfully!');
        $this->command->info('');
        $this->command->info('Users created:');
        $this->command->info('  - Admin: admin@spreadsheet.com / admin123');
        $this->command->info('  - John: john@example.com / password123');
        $this->command->info('  - Jane: jane@example.com / password123');
        $this->command->info('  - Bob: bob@example.com / password123');
        $this->command->info('');
        $this->command->info('Forms created:');
        $this->command->info('  1. Employee Information (with 5 entries)');
        $this->command->info('  2. Product Inventory (with 5 entries)');
        $this->command->info('  3. Customer Feedback (with 3 entries)');
        $this->command->info('');
        $this->command->info('Permissions assigned to demonstrate access control.');
    }
}
