<?php

namespace Database\Seeders;

use App\Models\Address;
use App\Models\Category;
use App\Models\Company;
use App\Models\CompanyUser;
use App\Models\Inquiry;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductPrice;
use App\Models\Quotation;
use App\Models\QuotationItem;
use App\Models\Review;
use App\Models\User;
use App\Notifications\MarketplaceNotification;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('password');

        // 1. Admin Account
        $admin = User::create([
            'name' => 'Vikram Deshpande',
            'email' => 'admin@bizsupply.in',
            'phone' => '+91 98201 00001',
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
            'email_verified_at' => now(),
            'password' => $password,
        ]);

        // 2. 8 Stationery Categories
        $categoryDefinitions = [
            ['name' => 'Office & Copier Paper', 'icon' => 'file-text', 'image' => 'images/products/paper-ream.svg', 'desc' => 'A4, A3, legal copier papers, thermal rolls, and continuous computer stationery.'],
            ['name' => 'Pens & Writing Instruments', 'icon' => 'pen-tool', 'image' => 'images/products/writing-pens.svg', 'desc' => 'Ball pens, gel pens, permanent markers, whiteboard markers, and highlighters.'],
            ['name' => 'Files, Folders & Binders', 'icon' => 'folder', 'image' => 'images/products/files-folders.svg', 'desc' => 'Lever arch box files, button folders, ring binders, and display books.'],
            ['name' => 'Notebooks & Registers', 'icon' => 'book-open', 'image' => 'images/products/notebooks.svg', 'desc' => 'Spiral notebooks, hardcover ledger registers, Ruled/Unruled school books.'],
            ['name' => 'Desk & Stapling Supplies', 'icon' => 'paperclip', 'image' => 'images/products/desk-supplies.svg', 'desc' => 'Heavy-duty staplers, paper punches, binder clips, sticky notes, and scissors.'],
            ['name' => 'Packaging & Adhesive Tapes', 'icon' => 'package', 'image' => 'images/products/packaging.svg', 'desc' => 'BOPP packing tapes, corrugated shipping boxes, bubble wraps, and glue sticks.'],
            ['name' => 'Boards & Presentation', 'icon' => 'presentation', 'image' => 'images/products/boards.svg', 'desc' => 'Magnetic whiteboards, pin notice boards, flipchart stands, and dusters.'],
            ['name' => 'Calculators & Office Tech', 'icon' => 'calculator', 'image' => 'images/products/office-electronics.svg', 'desc' => 'Desktop GST calculators, laminating pouches, shredder oils, and barcode labels.'],
        ];

        $categories = collect();
        foreach ($categoryDefinitions as $idx => $catDef) {
            $categories->push(Category::create([
                'name' => $catDef['name'],
                'slug' => Str::slug($catDef['name']),
                'description' => $catDef['desc'],
                'icon' => $catDef['icon'],
                'image' => $catDef['image'],
                'sort_order' => $idx + 1,
                'is_active' => true,
            ]));
        }

        // 3. 5 Verified Indian Suppliers
        $supplierConfigs = [
            [
                'user_name' => 'Suresh Mehta',
                'email' => 'sales@navneetpaper.in',
                'phone' => '+91 98204 11220',
                'company' => 'Navneet Paper Mills Pvt. Ltd.',
                'type' => 'manufacturer',
                'gst' => '27AAACN4521K1Z8',
                'city' => 'Mumbai',
                'state' => 'Maharashtra',
                'year' => 1998,
                'desc' => 'ISO-certified manufacturer and bulk supplier of high-brightness A4 copier paper, ledger registers, and school notebooks.',
            ],
            [
                'user_name' => 'Anand Kapoor',
                'email' => 'orders@luxorwriting.in',
                'phone' => '+91 98112 33445',
                'company' => 'Kapoor Writing Instruments Co.',
                'type' => 'manufacturer',
                'gst' => '07AAACK8812L1Z2',
                'city' => 'New Delhi',
                'state' => 'Delhi',
                'year' => 2004,
                'desc' => 'Bulk manufacturer of smooth-flow ball pens, gel pens, whiteboard markers, and corporate pen gift sets.',
            ],
            [
                'user_name' => 'Harpreet Singh',
                'email' => 'b2b@kangarooffice.in',
                'phone' => '+91 98155 66778',
                'company' => 'Ludhiana Office Essentials Ltd.',
                'type' => 'wholesaler',
                'gst' => '03AABCL9921M1Z5',
                'city' => 'Ludhiana',
                'state' => 'Punjab',
                'year' => 2001,
                'desc' => 'National wholesale hub for heavy-duty staplers, punches, binder clips, calculators, and office filing systems.',
            ],
            [
                'user_name' => 'Prakash Kulkarni',
                'email' => 'trade@deshmukhpackaging.in',
                'phone' => '+91 98230 77889',
                'company' => 'Deshmukh Packaging & Tapes',
                'type' => 'distributor',
                'gst' => '27AAACD7731P1Z4',
                'city' => 'Pune',
                'state' => 'Maharashtra',
                'year' => 2010,
                'desc' => 'Industrial and retail distributor of BOPP tapes, corrugated boxes, adhesives, and courier dispatch supplies.',
            ],
            [
                'user_name' => 'Ramesh Agarwal',
                'email' => 'wholesale@bharatstationery.in',
                'phone' => '+91 98310 55443',
                'company' => 'Bharat Stationery Emporium',
                'type' => 'wholesaler',
                'gst' => '19AAACB5542Q1Z9',
                'city' => 'Kolkata',
                'state' => 'West Bengal',
                'year' => 1995,
                'desc' => 'Eastern India\'s premier stationery wholesaler supplying arch files, presentation boards, and institutional supplies.',
            ],
        ];

        $supplierCompanies = collect();
        $supplierUsers = collect();

        foreach ($supplierConfigs as $idx => $cfg) {
            $supUser = User::create([
                'name' => $cfg['user_name'],
                'email' => $cfg['email'],
                'phone' => $cfg['phone'],
                'role' => User::ROLE_SUPPLIER,
                'is_active' => true,
                'email_verified_at' => now(),
                'password' => $password,
            ]);
            $supplierUsers->push($supUser);

            $company = Company::create([
                'name' => $cfg['company'],
                'slug' => Str::slug($cfg['company']),
                'business_type' => $cfg['type'],
                'gst_number' => $cfg['gst'],
                'email' => $cfg['email'],
                'phone' => $cfg['phone'],
                'description' => $cfg['desc'],
                'city' => $cfg['city'],
                'state' => $cfg['state'],
                'established_year' => $cfg['year'],
                'employee_count' => '50-150',
                'annual_turnover' => '₹10 Cr – ₹25 Cr',
                'verification_status' => Company::STATUS_APPROVED,
                'verified_at' => now(),
                'verified_by' => $admin->id,
                'is_featured' => $idx < 4,
            ]);
            $supplierCompanies->push($company);

            CompanyUser::create([
                'company_id' => $company->id,
                'user_id' => $supUser->id,
                'designation' => 'Managing Director',
                'is_primary' => true,
            ]);

            Address::create([
                'user_id' => $supUser->id,
                'company_id' => $company->id,
                'type' => 'warehouse',
                'label' => 'Main Dispatch Hub',
                'contact_name' => $cfg['user_name'],
                'contact_phone' => $cfg['phone'],
                'address_line_1' => 'Plot 14, Industrial Estate Phase II',
                'city' => $cfg['city'],
                'state' => $cfg['state'],
                'postal_code' => '400001',
                'country' => 'India',
                'is_default' => true,
            ]);
        }

        // 4. 10 Wholesale Buyers
        $buyerConfigs = [
            ['name' => 'Aarti Joshi', 'email' => 'procurement@vidyabooks.in', 'company' => 'Vidya Books & Stationery Mart', 'city' => 'Pune', 'state' => 'Maharashtra', 'type' => 'retailer'],
            ['name' => 'Manoj Tiwari', 'email' => 'purchase@sharmamart.in', 'company' => 'Sharma Retail Stationers', 'city' => 'Jaipur', 'state' => 'Rajasthan', 'type' => 'retailer'],
            ['name' => 'Deepa Nair', 'email' => 'admin@horizonacademy.edu.in', 'company' => 'Horizon Public Academy Trust', 'city' => 'Kochi', 'state' => 'Kerala', 'type' => 'corporate'],
            ['name' => 'Karan Malhotra', 'email' => 'ops@apexinfotech.in', 'company' => 'Apex Infotech Solutions Pvt. Ltd.', 'city' => 'Gurugram', 'state' => 'Haryana', 'type' => 'corporate'],
            ['name' => 'Sneha Patel', 'email' => 'orders@gujaratbooks.in', 'company' => 'Gujarat Book Depot', 'city' => 'Ahmedabad', 'state' => 'Gujarat', 'type' => 'retailer'],
            ['name' => 'Rahul Verma', 'email' => 'buy@vermaoffice.in', 'company' => 'Verma Office Needs', 'city' => 'Lucknow', 'state' => 'Uttar Pradesh', 'type' => 'retailer'],
            ['name' => 'Neha Reddy', 'email' => 'supply@deccanenterprises.in', 'company' => 'Deccan Corporate Supplies', 'city' => 'Hyderabad', 'state' => 'Telangana', 'type' => 'corporate'],
            ['name' => 'Sanjay Iyer', 'email' => 'desk@chennaicampus.in', 'company' => 'Chennai Campus Stores', 'city' => 'Chennai', 'state' => 'Tamil Nadu', 'type' => 'retailer'],
            ['name' => 'Pooja Kulkarni', 'email' => 'store@sahydribooks.in', 'company' => 'Sahyadri Stationery House', 'city' => 'Nashik', 'state' => 'Maharashtra', 'type' => 'retailer'],
            ['name' => 'Amit Chatterjee', 'email' => 'procure@bengalcommerce.in', 'company' => 'Bengal Commerce Associates', 'city' => 'Kolkata', 'state' => 'West Bengal', 'type' => 'corporate'],
        ];

        $buyerUsers = collect();
        $buyerCompanies = collect();

        foreach ($buyerConfigs as $idx => $bCfg) {
            $bUser = User::create([
                'name' => $bCfg['name'],
                'email' => $bCfg['email'],
                'phone' => '+91 98900 ' . str_pad((string) (10000 + $idx), 5, '0', STR_PAD_LEFT),
                'role' => User::ROLE_BUYER,
                'is_active' => true,
                'email_verified_at' => now(),
                'password' => $password,
            ]);
            $buyerUsers->push($bUser);

            $bComp = Company::create([
                'name' => $bCfg['company'],
                'slug' => Str::slug($bCfg['company']),
                'business_type' => $bCfg['type'],
                'gst_number' => '27AABCB' . (1000 + $idx) . 'H1Z1',
                'email' => $bCfg['email'],
                'phone' => $bUser->phone,
                'city' => $bCfg['city'],
                'state' => $bCfg['state'],
                'verification_status' => Company::STATUS_APPROVED,
                'verified_at' => now(),
                'verified_by' => $admin->id,
            ]);
            $buyerCompanies->push($bComp);

            CompanyUser::create([
                'company_id' => $bComp->id,
                'user_id' => $bUser->id,
                'designation' => 'Procurement Manager',
                'is_primary' => true,
            ]);

            Address::create([
                'user_id' => $bUser->id,
                'company_id' => $bComp->id,
                'type' => 'shipping',
                'label' => 'Primary Store / Office',
                'contact_name' => $bCfg['name'],
                'contact_phone' => $bUser->phone,
                'address_line_1' => ($idx + 12) . ' MG Road Commercial Complex',
                'city' => $bCfg['city'],
                'state' => $bCfg['state'],
                'postal_code' => (string) (411001 + $idx),
                'country' => 'India',
                'is_default' => true,
            ]);
        }

        // 5. 30 Realistic Wholesale Stationery Products
        $productCatalog = [
            // Cat 0: Office & Copier Paper (4 products)
            ['cat' => 0, 'sup' => 0, 'name' => 'JK Copier A4 80 GSM White Paper (500 Sheets)', 'sku' => 'BS-PAP-001', 'brand' => 'JK Paper', 'unit' => 'Ream', 'price' => 295, 'moq' => 20, 'gst' => 12, 'hsn' => '4802', 'featured' => true],
            ['cat' => 0, 'sup' => 0, 'name' => 'Century Star A4 75 GSM Office Paper Ream', 'sku' => 'BS-PAP-002', 'brand' => 'Century', 'unit' => 'Ream', 'price' => 255, 'moq' => 25, 'gst' => 12, 'hsn' => '4802', 'featured' => true],
            ['cat' => 0, 'sup' => 0, 'name' => 'Trident Royal Touch A3 100 GSM Printing Paper', 'sku' => 'BS-PAP-003', 'brand' => 'Trident', 'unit' => 'Ream', 'price' => 540, 'moq' => 10, 'gst' => 12, 'hsn' => '4802', 'featured' => false],
            ['cat' => 0, 'sup' => 4, 'name' => 'Thermal Billing Paper Rolls 79mm x 50m (Pack of 10)', 'sku' => 'BS-PAP-004', 'brand' => 'BharatRoll', 'unit' => 'Pack', 'price' => 380, 'moq' => 15, 'gst' => 18, 'hsn' => '4811', 'featured' => false],

            // Cat 1: Pens & Writing Instruments (4 products)
            ['cat' => 1, 'sup' => 1, 'name' => 'SmoothFlow Blue Ballpoint Pens (Box of 50)', 'sku' => 'BS-PEN-005', 'brand' => 'Luxor', 'unit' => 'Box', 'price' => 240, 'moq' => 20, 'gst' => 18, 'hsn' => '9608', 'featured' => true],
            ['cat' => 1, 'sup' => 1, 'name' => 'FineTip 0.5mm Waterproof Gel Pens (Pack of 20)', 'sku' => 'BS-PEN-006', 'brand' => 'Reynolds', 'unit' => 'Pack', 'price' => 190, 'moq' => 25, 'gst' => 18, 'hsn' => '9608', 'featured' => true],
            ['cat' => 1, 'sup' => 1, 'name' => 'Refillable Whiteboard Markers 4-Color Set (Box of 12)', 'sku' => 'BS-PEN-007', 'brand' => 'Camlin', 'unit' => 'Box', 'price' => 310, 'moq' => 15, 'gst' => 18, 'hsn' => '9608', 'featured' => false],
            ['cat' => 1, 'sup' => 1, 'name' => 'Chisel Tip Permanent Markers Black (Box of 20)', 'sku' => 'BS-PEN-008', 'brand' => 'Luxor', 'unit' => 'Box', 'price' => 340, 'moq' => 15, 'gst' => 18, 'hsn' => '9608', 'featured' => false],

            // Cat 2: Files, Folders & Binders (4 products)
            ['cat' => 2, 'sup' => 4, 'name' => 'Heavy-Duty Lever Arch Box File Foolscap (Pack of 10)', 'sku' => 'BS-FIL-009', 'brand' => 'Solo', 'unit' => 'Pack', 'price' => 920, 'moq' => 10, 'gst' => 18, 'hsn' => '4820', 'featured' => true],
            ['cat' => 2, 'sup' => 4, 'name' => 'Transparent Poly Button Document Folders (Pack of 24)', 'sku' => 'BS-FIL-010', 'brand' => 'WorldOne', 'unit' => 'Pack', 'price' => 360, 'moq' => 20, 'gst' => 18, 'hsn' => '3926', 'featured' => false],
            ['cat' => 2, 'sup' => 2, 'name' => '2D-Ring Presentation Binder A4 25mm Spine', 'sku' => 'BS-FIL-011', 'brand' => 'Solo', 'unit' => 'Piece', 'price' => 115, 'moq' => 50, 'gst' => 18, 'hsn' => '4820', 'featured' => false],
            ['cat' => 2, 'sup' => 4, 'name' => '40-Pocket A4 Clear Display Book Folder', 'sku' => 'BS-FIL-012', 'brand' => 'BharatFile', 'unit' => 'Piece', 'price' => 88, 'moq' => 40, 'gst' => 18, 'hsn' => '3926', 'featured' => false],

            // Cat 3: Notebooks & Registers (4 products)
            ['cat' => 3, 'sup' => 0, 'name' => 'A4 Spiral Bound Ruled Notebook 200 Pages (Pack of 12)', 'sku' => 'BS-NTB-013', 'brand' => 'Classmate', 'unit' => 'Pack', 'price' => 780, 'moq' => 10, 'gst' => 12, 'hsn' => '4820', 'featured' => true],
            ['cat' => 3, 'sup' => 0, 'name' => 'Hardbound Numbered Ledger Register 400 Pages', 'sku' => 'BS-NTB-014', 'brand' => 'Navneet', 'unit' => 'Piece', 'price' => 165, 'moq' => 30, 'gst' => 12, 'hsn' => '4820', 'featured' => false],
            ['cat' => 3, 'sup' => 0, 'name' => 'Long King-Size School Exercise Book 172 Pages (Carton of 60)', 'sku' => 'BS-NTB-015', 'brand' => 'Navneet', 'unit' => 'Carton', 'price' => 2100, 'moq' => 5, 'gst' => 12, 'hsn' => '4820', 'featured' => true],
            ['cat' => 3, 'sup' => 1, 'name' => 'Executive PU Leatherette A5 Corporate Diary', 'sku' => 'BS-NTB-016', 'brand' => 'Nightingale', 'unit' => 'Piece', 'price' => 145, 'moq' => 50, 'gst' => 18, 'hsn' => '4820', 'featured' => false],

            // Cat 4: Desk & Stapling Supplies (4 products)
            ['cat' => 4, 'sup' => 2, 'name' => 'Kangaro No.10 All-Metal Desktop Stapler (Box of 10)', 'sku' => 'BS-DSK-017', 'brand' => 'Kangaro', 'unit' => 'Box', 'price' => 680, 'moq' => 10, 'gst' => 18, 'hsn' => '8472', 'featured' => true],
            ['cat' => 4, 'sup' => 2, 'name' => 'Double-Hole Heavy Paper Punch DP-600 (Pack of 5)', 'sku' => 'BS-DSK-018', 'brand' => 'Kangaro', 'unit' => 'Pack', 'price' => 750, 'moq' => 10, 'gst' => 18, 'hsn' => '8472', 'featured' => false],
            ['cat' => 4, 'sup' => 2, 'name' => 'Neon Sticky Notes 3x3 Inch 100 Sheets (Pack of 24 Pads)', 'sku' => 'BS-DSK-019', 'brand' => 'Oddy', 'unit' => 'Pack', 'price' => 420, 'moq' => 20, 'gst' => 18, 'hsn' => '4820', 'featured' => false],
            ['cat' => 4, 'sup' => 2, 'name' => 'Black Metal Binder Clips 32mm (Box of 144)', 'sku' => 'BS-DSK-020', 'brand' => 'Oddy', 'unit' => 'Box', 'price' => 390, 'moq' => 15, 'gst' => 18, 'hsn' => '8305', 'featured' => false],

            // Cat 5: Packaging & Adhesive Tapes (4 products)
            ['cat' => 5, 'sup' => 3, 'name' => 'Transparent BOPP Packing Tape 48mm x 65m (Box of 72 Rolls)', 'sku' => 'BS-PKG-021', 'brand' => 'Wonder', 'unit' => 'Box', 'price' => 2350, 'moq' => 5, 'gst' => 18, 'hsn' => '3919', 'featured' => false],
            ['cat' => 5, 'sup' => 3, 'name' => '5-Ply Corrugated E-Commerce Shipping Boxes 12x10x6 (Bundle of 50)', 'sku' => 'BS-PKG-022', 'brand' => 'DeshmukhPack', 'unit' => 'Pack', 'price' => 1450, 'moq' => 10, 'gst' => 18, 'hsn' => '4819', 'featured' => false],
            ['cat' => 5, 'sup' => 3, 'name' => 'Non-Toxic White PVA Craft Glue Sticks 15g (Box of 30)', 'sku' => 'BS-PKG-023', 'brand' => 'Fevistik', 'unit' => 'Box', 'price' => 690, 'moq' => 10, 'gst' => 18, 'hsn' => '3506', 'featured' => false],
            ['cat' => 5, 'sup' => 3, 'name' => 'Tamper-Evident Security Courier Bags 10x14 (Pack of 200)', 'sku' => 'BS-PKG-024', 'brand' => 'DeshmukhPack', 'unit' => 'Pack', 'price' => 760, 'moq' => 10, 'gst' => 18, 'hsn' => '3923', 'featured' => false],

            // Cat 6: Boards & Presentation (3 products)
            ['cat' => 6, 'sup' => 4, 'name' => 'Aluminum Frame Magnetic Whiteboard 4x3 Feet', 'sku' => 'BS-BRD-025', 'brand' => 'Pragati', 'unit' => 'Piece', 'price' => 1850, 'moq' => 5, 'gst' => 18, 'hsn' => '9610', 'featured' => false],
            ['cat' => 6, 'sup' => 4, 'name' => 'Velvet Fabric Notice Pin Board 3x2 Feet', 'sku' => 'BS-BRD-026', 'brand' => 'Pragati', 'unit' => 'Piece', 'price' => 1120, 'moq' => 6, 'gst' => 18, 'hsn' => '9610', 'featured' => false],
            ['cat' => 6, 'sup' => 4, 'name' => 'Tripod Easel Flipchart Stand with Clamp', 'sku' => 'BS-BRD-027', 'brand' => 'BharatBoard', 'unit' => 'Piece', 'price' => 2650, 'moq' => 4, 'gst' => 18, 'hsn' => '9610', 'featured' => false],

            // Cat 7: Calculators & Office Tech (3 products)
            ['cat' => 7, 'sup' => 2, 'name' => 'Casio MJ-12D 12-Digit Desktop GST Calculator (Pack of 5)', 'sku' => 'BS-ELC-028', 'brand' => 'Casio', 'unit' => 'Pack', 'price' => 2150, 'moq' => 5, 'gst' => 18, 'hsn' => '8470', 'featured' => false],
            ['cat' => 7, 'sup' => 3, 'name' => 'A4 Glossy Thermal Laminating Pouches 125 Micron (Box of 100)', 'sku' => 'BS-ELC-029', 'brand' => 'Oddy', 'unit' => 'Box', 'price' => 410, 'moq' => 15, 'gst' => 18, 'hsn' => '3920', 'featured' => false],
            ['cat' => 7, 'sup' => 2, 'name' => 'Self-Adhesive Barcode Shipping Labels 4x6 (Roll of 1000)', 'sku' => 'BS-ELC-030', 'brand' => 'DeshmukhPack', 'unit' => 'Roll', 'price' => 320, 'moq' => 20, 'gst' => 18, 'hsn' => '4821', 'featured' => false],
        ];

        $products = collect();
        foreach ($productCatalog as $idx => $item) {
            $category = $categories[$item['cat']];
            $company = $supplierCompanies[$item['sup']];
            $regularPrice = (float) $item['price'];
            $moq = (int) $item['moq'];

            $product = Product::create([
                'company_id' => $company->id,
                'category_id' => $category->id,
                'name' => $item['name'],
                'slug' => Str::slug($item['name']) . '-' . ($idx + 1),
                'sku' => $item['sku'],
                'brand' => $item['brand'],
                'short_description' => "Factory-direct wholesale {$item['name']} for retail stationery stores and institutional buyers.",
                'description' => "High-demand B2B wholesale {$item['name']} supplied directly by {$company->name}. Ideal for retail resellers, educational institutions, and corporate procurement teams. Packed securely in export-grade master cartons with full GST tax invoicing.",
                'unit' => $item['unit'],
                'regular_price' => $regularPrice,
                'moq' => $moq,
                'stock_quantity' => 1500 + ($idx * 120),
                'hsn_code' => $item['hsn'],
                'gst_rate' => $item['gst'],
                'lead_time_days' => 2 + ($idx % 4),
                'specifications' => [
                    'Brand' => $item['brand'],
                    'HSN Code' => $item['hsn'],
                    'Selling Unit' => $item['unit'],
                    'Origin' => 'Made in India',
                ],
                'approval_status' => Product::STATUS_APPROVED,
                'approved_at' => now(),
                'approved_by' => $admin->id,
                'is_featured' => $item['featured'],
                'is_active' => true,
                'views_count' => 80 + ($idx * 17),
            ]);

            ProductImage::create([
                'product_id' => $product->id,
                'image_path' => $category->image,
                'alt_text' => $product->name,
                'is_primary' => true,
                'sort_order' => 1,
            ]);

            // 3 Bulk Pricing Slabs
            ProductPrice::create([
                'product_id' => $product->id,
                'min_qty' => $moq,
                'max_qty' => ($moq * 5) - 1,
                'unit_price' => round($regularPrice * 0.92, 2),
            ]);
            ProductPrice::create([
                'product_id' => $product->id,
                'min_qty' => $moq * 5,
                'max_qty' => ($moq * 15) - 1,
                'unit_price' => round($regularPrice * 0.84, 2),
            ]);
            ProductPrice::create([
                'product_id' => $product->id,
                'min_qty' => $moq * 15,
                'max_qty' => null,
                'unit_price' => round($regularPrice * 0.76, 2),
            ]);

            $products->push($product);
        }

        // 6. Sample Inquiries, Quotations & Orders
        $demoBuyer = $buyerUsers[0];
        $demoBuyerCompany = $buyerCompanies[0];

        // 6a. Inquiries + Quotations + Converted Order
        for ($i = 0; $i < 6; $i++) {
            $buyer = $buyerUsers[$i];
            $bCompany = $buyerCompanies[$i];
            $product = $products[$i * 3];
            $supCompany = $product->company;
            $supUser = $supCompany->users()->first();

            $qty = $product->moq * 6;
            $inquiry = Inquiry::create([
                'inquiry_number' => 'INQ-2026-000' . ($i + 1),
                'buyer_id' => $buyer->id,
                'buyer_company_id' => $bCompany->id,
                'supplier_company_id' => $supCompany->id,
                'product_id' => $product->id,
                'requested_quantity' => $qty,
                'target_price' => round((float) $product->regular_price * 0.82, 2),
                'delivery_city' => $bCompany->city,
                'delivery_state' => $bCompany->state,
                'requirements' => 'Need GST tax invoice and master carton pallet packing.',
                'status' => $i < 2 ? Inquiry::STATUS_OPEN : ($i < 4 ? Inquiry::STATUS_QUOTED : Inquiry::STATUS_ACCEPTED),
            ]);

            if ($i >= 2) {
                $unitRate = round((float) $product->regular_price * 0.83, 2);
                $subtotal = round($unitRate * $qty, 2);
                $gst = round(($subtotal * (float) $product->gst_rate) / 100, 2);
                $total = round($subtotal + $gst, 2);
                $qStatus = $i >= 4 ? Quotation::STATUS_CONVERTED : Quotation::STATUS_SENT;

                $quotation = Quotation::create([
                    'quotation_number' => 'QTN-2026-000' . ($i + 1),
                    'inquiry_id' => $inquiry->id,
                    'supplier_id' => $supUser->id,
                    'supplier_company_id' => $supCompany->id,
                    'buyer_id' => $buyer->id,
                    'buyer_company_id' => $bCompany->id,
                    'subtotal' => $subtotal,
                    'gst_amount' => $gst,
                    'shipping_charge' => 0,
                    'total_amount' => $total,
                    'delivery_days' => 4,
                    'valid_until' => now()->addDays(15),
                    'terms_conditions' => '50% advance via NEFT/RTGS, balance on dispatch.',
                    'status' => $qStatus,
                    'responded_at' => $i >= 4 ? now()->subDay() : null,
                ]);

                QuotationItem::create([
                    'quotation_id' => $quotation->id,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'sku' => $product->sku,
                    'unit' => $product->unit,
                    'quantity' => $qty,
                    'offered_unit_price' => $unitRate,
                    'gst_rate' => $product->gst_rate,
                    'line_total' => $subtotal,
                ]);

                if ($i >= 4) {
                    $order = Order::create([
                        'order_number' => 'ORD-2026-000' . ($i + 1),
                        'buyer_id' => $buyer->id,
                        'buyer_company_id' => $bCompany->id,
                        'supplier_company_id' => $supCompany->id,
                        'quotation_id' => $quotation->id,
                        'subtotal' => $subtotal,
                        'gst_amount' => $gst,
                        'shipping_amount' => 0,
                        'total_amount' => $total,
                        'status' => $i === 4 ? Order::STATUS_DELIVERED : Order::STATUS_SHIPPED,
                        'payment_status' => 'paid',
                        'confirmed_at' => now()->subDays(5),
                        'shipped_at' => now()->subDays(2),
                        'delivered_at' => $i === 4 ? now()->subDay() : null,
                    ]);

                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'sku' => $product->sku,
                        'unit' => $product->unit,
                        'quantity' => $qty,
                        'unit_price' => $unitRate,
                        'gst_rate' => $product->gst_rate,
                        'gst_amount' => $gst,
                        'line_total' => $subtotal,
                    ]);

                    Payment::create([
                        'order_id' => $order->id,
                        'transaction_reference' => 'NEFT-2026-00' . ($i + 1),
                        'payment_method' => 'neft_rtgs',
                        'amount' => $total,
                        'status' => 'completed',
                        'paid_at' => now()->subDays(4),
                        'recorded_by' => $admin->id,
                    ]);
                }
            }
        }

        // Extra inquiries & direct orders for Demo Buyer (procurement@vidyabooks.in)
        $demoProd1 = $products[0];
        $demoProd2 = $products[4];
        $demoInq = Inquiry::create([
            'inquiry_number' => 'INQ-2026-0099',
            'buyer_id' => $demoBuyer->id,
            'buyer_company_id' => $demoBuyerCompany->id,
            'supplier_company_id' => $demoProd2->company_id,
            'product_id' => $demoProd2->id,
            'requested_quantity' => 250,
            'target_price' => 195,
            'delivery_city' => 'Pune',
            'delivery_state' => 'Maharashtra',
            'requirements' => 'Monthly recurring requirement for school & retail supply.',
            'status' => Inquiry::STATUS_QUOTED,
        ]);

        $qSub = 250 * 200.00;
        $qGst = round($qSub * 0.18, 2);
        $demoQuote = Quotation::create([
            'quotation_number' => 'QTN-2026-0099',
            'inquiry_id' => $demoInq->id,
            'supplier_id' => $demoProd2->company->users()->first()->id,
            'supplier_company_id' => $demoProd2->company_id,
            'buyer_id' => $demoBuyer->id,
            'buyer_company_id' => $demoBuyerCompany->id,
            'subtotal' => $qSub,
            'gst_amount' => $qGst,
            'shipping_charge' => 0,
            'total_amount' => $qSub + $qGst,
            'delivery_days' => 3,
            'valid_until' => now()->addDays(14),
            'terms_conditions' => 'Net-15 credit available for repeat orders.',
            'status' => Quotation::STATUS_SENT,
        ]);

        QuotationItem::create([
            'quotation_id' => $demoQuote->id,
            'product_id' => $demoProd2->id,
            'product_name' => $demoProd2->name,
            'sku' => $demoProd2->sku,
            'unit' => $demoProd2->unit,
            'quantity' => 250,
            'offered_unit_price' => 200.00,
            'gst_rate' => 18,
            'line_total' => $qSub,
        ]);

        // Sample Reviews
        Review::create([
            'product_id' => $demoProd1->id,
            'user_id' => $demoBuyer->id,
            'rating' => 5,
            'title' => 'Crisp brightness and zero printer jams',
            'comment' => 'We ordered 150 reams for our Pune retail branch. Delivery arrived in 3 days with intact master cartons.',
            'is_approved' => true,
        ]);

        Review::create([
            'product_id' => $demoProd2->id,
            'user_id' => $buyerUsers[1]->id,
            'rating' => 5,
            'title' => 'Fast-moving retail stock',
            'comment' => 'Great wholesale margin on the 100+ box slab. Consistent ink flow.',
            'is_approved' => true,
        ]);

        // Sample Notifications
        $demoBuyer->notify(new MarketplaceNotification(
            'Quotation QTN-2026-0099 Received',
            'Kapoor Writing Instruments Co. sent a quotation for SmoothFlow Blue Ballpoint Pens.',
            'quotation',
            route('buyer.quotations.show', $demoQuote)
        ));

        $supplierUsers[0]->notify(new MarketplaceNotification(
            'Welcome to BizSupply Supplier Portal',
            'Your company Navneet Paper Mills Pvt. Ltd. is GST-verified and live on the marketplace.',
            'approval',
            route('supplier.dashboard')
        ));
    }
}
