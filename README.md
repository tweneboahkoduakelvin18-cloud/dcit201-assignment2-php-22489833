# dcit201-assignment2-php-22489833
Full Name:Kelvin Tweneboah Kodua Ayimadu
Student ID: 22489833
GitHub Repository:https://github.com/tweneboahkoduakelvin18-cloud/dcit201-assignment2-php-22489833


How to Run Each Question

Make sure PHP 8.1+ is installed the ru the following

Question 1: Encapsulation (Student Academic Record)
cd q1
php index.php

Question 2: Inheritance (Campus Shop Products)
cd ../q2
php index.php

Question 3: Polymorphism (Checkout Payment Methods)
cd ../q3
php index.php

 Question 4: Abstraction (Report Exporters)
cd ../q4
php index.php



Program Output

 Question 1 Output

=== Question 1: StudentRecord Tests ===

Created record for: Kwame Mensah (ID: 10987654)

--- Adding valid scores ---
DCIT 201 (84.5): added
DCIT 203 (72.0): added
DCIT 205 (66.0): added

--- Testing rejected scores ---
Score above 100 (DCIT 207, 105.0): rejected
Duplicate course (DCIT 201, 90.0): rejected
Badly formatted code (dcit201, 75.0): rejected

--- Results ---
Course count: 3
Average score: 74.17
Grade for DCIT 201: A
Grade for DCIT 203: B
Grade for DCIT 205: C+
Grade for DCIT 999 (not added): N/A

--- Encapsulation & Error Handling ---
Empty name rejected: Student name cannot be empty.
Cannot access $scores directly: Cannot access private property StudentRecord::$scores
Cannot modify $studentId: Cannot modify readonly property StudentRecord::$studentId


Question 2 Output

=== Question 2: Campus Shop Products ===

--- Product Summaries ---
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2027-06-30
Peak Milk Tin (FD-002) - GHS 18.50 | Expires: 2026-11-15
Binatone Standing Fan (EL-001) - GHS 450.00 | Warranty: 12 months
Samsung Galaxy A55 (SP-001) - GHS 5,200.00 | Warranty: 24 months | Storage: 256GB

--- Expiry Check (Today: 2026-12-28) ---
Jasmine Rice expired? No
Peak Milk expired? Yes

--- Applying 10% discount to smartphone ---
Samsung Galaxy A55 (SP-001) - GHS 4,680.00 | Warranty: 24 months | Storage: 256GB

--- Inheritance Checks ---
Is $phone an instance of Product? Yes
Parent class of SmartPhone: ElectronicItem
Parent class of ElectronicItem: Product


Question 3 Output

=== Question 3: Checkout Payment Methods ===

Amount: GHS 200.00 | Method: Mobile Money (MTN - 0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending in 9012 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50

Total of all fees: GHS 10.50

--- Testing invalid MobileMoney number ---
Rejected: Phone number must be 10 digits starting with 0.
```

Question 4 Output

=== Question 4: Report Exporters ===

--- CSV Export ---
Student,Course,Score
Ama Osei,DCIT 201,88
Kofi Boateng,DCIT 201,74
Esi Mensah,DCIT 201,91
Total records: 3 | Generated on 2026-12-28
Saved CSV to: /path/to/q4/output/lab_scores.csv

--- Markdown Export ---
 Lab Scores Report

| Student | Course | Score |
| --- | --- | --- |
| Ama Osei | DCIT 201 | 88 |
| Kofi Boateng | DCIT 201 | 74 |
| Esi Mensah | DCIT 201 | 91 |

Total records: 3 | Generated on 2026-12-28
Saved Markdown to: /path/to/q4/output/lab_scores.md

--- Abstract Class Instantiation Test ---
Cannot instantiate ReportExporter: Cannot instantiate abstract class ReportExporter

 "In Your README" Answers
Question 1: Encapsulation (`StudentRecord`)
Difference between private and readonly:
-private controls visibility (who can access a property). A private property can only be read or modified from inside the class itself; attempting to access it from outside throws an Error.
- readonly controls mutability (whether a property can change after being set). A readonly property can be initialized once (typically in the constructor) and can never be overwritten afterward, even from inside the class.

Why $studentId is public readonly while $scores is private:
-$studentId needs to be read freely by other parts of the system (e.g., printing transcripts or looking up records), so public visibility makes sense without needing a boilerplate getter method. However, a student's ID must never change once assigned, so readonly guarantees immutability.
- $scores holds mutable internal data that requires strict validation before any entry is added (checking course code format, 0–100 score range, and preventing duplicates). Making it private forces all changes through addScore(), ensuring the data can never be corrupted from outside the class.

 Question 2: Inheritance (Campus Shop Products)
Why SmartPhone can use $this->name but not $this->sku:
-$name is declared protected in Product. Protected properties are accessible within the class that defines them and any subclass that inherits from it (including grandchildren like `SmartPhone`).
- $sku is declared private in Product. Private properties are strictly visible only inside the exact class where they are declared (Product). Neither ElectronicItem nor SmartPhone can access $this->sku directly; they must use the inherited getSku() method instead.

Overriding getSku() in FoodItem:
Attempting to declare public function getSku(): string inside FoodItem` produces a fatal error, 

Fatal error: Cannot override final method Product::getSku() in FoodItem.php on line 19

Explanation: In Product, getSku() is marked with the final keyword. This locks the method's implementation so that no subclass can change or override it, guaranteeing that every product returns its SKU in the exact same way.


Question 3: Polymorphism (Checkout Payment Methods)
How checkout() gives a different result for each object:
This works because of polymorphism and dynamic dispatch. The checkout() function only depends on the PaymentMethod interface contract, not on any specific class. When PHP executes $method->getName() and $method->getFee($amount), it dynamically dispatches the call to whichever concrete implementation belongs to the object passed in at runtime.

Supporting a new payment type (e.g., a Gift Voucher)
- What you would need to add: A new class (GiftVoucher) that implements the PaymentMethod interface and defines its own getName() and getFee() methods.
- What you would NOT need to change: The PaymentMethod interface, the checkout() function, and all existing payment classes (MobileMoney, CardPayment, CashPayment, BankTransfer).


 Question 4: Abstraction (Report Exporters)
Why export() is final while formatHeader() and formatRow() are abstract:
This is the Template Method pattern. The overall sequence of building a report (header, then each row, then footer) must stay identical across all exporters, so export() is marked final to lock that workflow and prevent subclasses from accidentally breaking it. Meanwhile, the formatting of the header and each row depends on the output format (comma-separated for CSV vs. pipe-separated tables for Markdown), so formatHeader() and formatRow() are marked abstract to force every subclass to supply its own implementation.

Roles of the interface, abstract class, and trait:

| Construct | Role in This Solution |
| :--- | :--- |
| Interface (Exportable) | Defines the public contract (export() and getFileExtension()). It guarantees that functions like saveReport() can accept any exportable object without caring how it works internally. 
| Abstract class (ReportExporter)| Provides the shared structure, state ($title, $date), and fixed algorithm (export()), while deferring format-specific steps to subclasses. It cannot be instantiated directly because it is incomplete on its own. |
| Trait (Timestampable) | Provides reusable horizontal behavior (stamp()) that can be mixed into ReportExporter (or any other unrelated class) without forcing it into a rigid inheritance hierarchy. |


AI Tool Usage Statement

I used an AI assistant (Gemini) during this assignment to help review  PHP syntax, double-check that my classes and methods matched the assignment requirements, and understand how to implement certain conditions. I wrote, reviewed and verified the code outputs.In all I use AI as a guide to implement the work myself. 
