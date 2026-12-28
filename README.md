# DCIT 201 Assignment 2

**Name:** Ayitey Japhet  
**Student ID:** 22459107  
**Repository:** https://github.com/japhethbaba64-rgb/dcit201-assignment2-php-22459107

## Question 1

Run from the `q1-encapsulation` folder:

```
php index.php
```

Output:

```
22459107 Ayitey Japhet
DCIT 201 = 85: accepted
DCIT 203 = 72: accepted
MATH 223 = 64.5: accepted
UGRC 210 = 101: rejected
DCIT 201 again: rejected
dcit201 = 60: rejected
Courses: 3
DCIT 201 score: 85
Average: 73.83
DCIT 201 grade: A
DCIT 203 grade: B
MATH 223 grade: C
UGRC 210 grade: N/A
Caught: Name cannot be empty
Caught: Cannot access private property StudentRecord::$scores
Caught: Cannot modify readonly property StudentRecord::$studentId
```

### In your README

`private` controls who can reach a property: only code inside the class. `readonly` controls changing it: it is set once and never changed again. `$studentId` is `public` so it can be read from outside, and `readonly` so nobody can change it. `$scores` is `private` because it must change when courses are added, but only through `addScore()`, which checks the data.

## Question 2

Run from the `q2-inheritance` folder:

```
php index.php
```

Output:

```
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2027-12-31
Fresh Milk 1L (FD-002) - GHS 25.00 | Expires: 2026-01-15
Electric Kettle (EL-001) - GHS 180.00 | Warranty: 12 months
Galaxy A15 (PH-001) - GHS 2000.00 | Warranty: 24 months | Storage: 128 GB
Rice expired: no
Milk expired: yes
After 10% discount: Galaxy A15 (PH-001) - GHS 1800.00 | Warranty: 24 months | Storage: 128 GB
SmartPhone instanceof Product: true
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
```

### In your README

`$name` is `protected`, so subclasses such as `SmartPhone` can use it. `$sku` is `private`, so only `Product` can use it; subclasses call `getSku()` instead.

Error from overriding `getSku()` in `FoodItem`:

```
PHP Fatal error:  Cannot override final method Product::getSku() in /tmp/q2/FoodItem.php on line 14
```

`getSku()` is declared `final` in `Product`, so a subclass cannot replace it.

## Question 3

Run from the `q3-polymorphism` folder:

```
php index.php
```

Output:

```
Amount: GHS 200.00 | MTN Mobile Money | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Card ending 1234 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Bank transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
Caught: Phone number must be 10 digits starting with 0
```

### In your README

`checkout()` only knows it has a `PaymentMethod`. When it calls `getName()` and `getFee()`, PHP runs the version belonging to the object's own class. To support a gift voucher, I would add a `GiftVoucher` class that implements `PaymentMethod`. `checkout()`, the interface and the other payment classes would not change.

## Question 4

Run from the `q4-abstraction` folder:

```
php index.php
```

Output:

```
ID,Name,Score
10000001,Ama Mensah,78
10000002,Kofi Boateng,85
10000003,Esi Quaye,66
Records: 3
Generated on 2026-12-27

Saved to output/lab-scores.csv

# Lab Scores

| ID | Name | Score |
| --- | --- | --- |
| 10000001 | Ama Mensah | 78 |
| 10000002 | Kofi Boateng | 85 |
| 10000003 | Esi Quaye | 66 |

Records: 3

Generated on 2026-12-27

Saved to output/lab-scores.md

Caught: Cannot instantiate abstract class ReportExporter
```

### In your README

`export()` is `final` so every report follows the same steps: header, rows, footer. `formatHeader()` and `formatRow()` are `abstract` because each format must supply its own. The interface `Exportable` says what an exporter can do, and `saveReport()` depends only on it. The abstract class `ReportExporter` holds the shared data and steps. The trait `Timestampable` is a reusable piece of code that any class can include.

## AI statement

I used Claude (an AI tool by Anthropic). It wrote the PHP code, the test programs and the draft of this README, including the written answers.
