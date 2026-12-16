<?php

return [
    // GST calculation ke liye "TAX INVOICE" rakho. Proforma chahiye to "PROFORMA INVOICE".
    'document_title' => 'PROFORMA INVOICE',
    'seller_state_code' => '06',

    'company' => [
        'name'            => 'BAJAJ HOLOGRAPHICS',
        'address'         => "Unit No-820, Tower-A, SPAZE-IT PARK, Sector-49, Sohna Road\nGurugram, Haryana, India - 122018",
        'phone'           => 'Tel: +91 9810101010 | Mob: +91 9667134561',
        'email'           => 'sales@bajajholographics.com',
        'web'             => 'www.bajajholographics.com',
        'logo'            => 'https://www.bajajholographics.com/image/logo/lOGO_2.png',
        'signatory'       => 'BAJAJ HOLOGRAPHICS',
        'signatory_title' => 'MANAGER',

        // GST ke liye zaroori. GSTIN confirm karo: screenshot wala GSTIN
        // IMT Manesar address par tha, Sohna Road address ka GSTIN alag ho sakta hai.
        'gstin'      => '06AUNPB1081D1Z3',
        'state'      => 'Haryana',
        'state_code' => '06',
        
        'header' => [
            'name'  => 'Bajaj Holographics',
            'lines' => [
                'Unit No-820, Tower-A, SPAZE-IT PARK, Sector-49',
                'Sohna Road Gurugram, Haryana, India - 122018',
                'GSTIN/UIN: 06AUNPB1081D1Z3',
                'State Name : Haryana, Code : 06',
                'Contact : +91-9810156578',
                'E-Mail : order@bajajholographics.com',
            ],
        ],
    ],

    'bank' => [
        'bank'       => 'SBI Bank., Branch: IMT Manesar , Gurgaon',
        'rtgs_ifsc'  => 'ICIC0000928',
        'account_no' => '39662254910',
        'swift'      => 'SBIN0016371',
        'favouring'  => 'Bajaj Holographics',
    ],

    // Buyer/Consignee state dropdown ke liye (code => name)
       // Buyer/Consignee state dropdown ke liye (code => name)
    'states' => [
        '01' => 'Jammu & Kashmir',
        '02' => 'Himachal Pradesh',
        '03' => 'Punjab',
        '04' => 'Chandigarh',
        '05' => 'Uttarakhand',
        '06' => 'Haryana',
        '07' => 'Delhi',
        '08' => 'Rajasthan',
        '09' => 'Uttar Pradesh',
        '10' => 'Bihar',
        '11' => 'Sikkim',
        '12' => 'Arunachal Pradesh',
        '13' => 'Nagaland',
        '14' => 'Manipur',
        '15' => 'Mizoram',
        '16' => 'Tripura',
        '17' => 'Meghalaya',
        '18' => 'Assam',
        '19' => 'West Bengal',
        '20' => 'Jharkhand',
        '21' => 'Odisha',
        '22' => 'Chhattisgarh',
        '23' => 'Madhya Pradesh',
        '24' => 'Gujarat',
        '26' => 'Dadra and Nagar Haveli and Daman and Diu',
        '27' => 'Maharashtra',
        '28' => 'Andhra Pradesh (Old)',
        '29' => 'Karnataka',
        '30' => 'Goa',
        '31' => 'Lakshadweep',
        '32' => 'Kerala',
        '33' => 'Tamil Nadu',
        '34' => 'Puducherry',
        '35' => 'Andaman and Nicobar Islands',
        '36' => 'Telangana',
        '37' => 'Andhra Pradesh',
        '38' => 'Ladakh',
        '97' => 'Other Territory',
        '99' => 'Centre Jurisdiction',
    ],

    'ref_prefix' => 'PR-BH',
    'ref_start'  => 101,

    'default_terms' => implode("\n", [
        'PRICES: Above offered prices are Ex-Works. Packing charges as actual value.',
        'DELIVERY: 12-14 weeks after confirmation of order along with advance.',
        'PAYMENT: 60% advance, 40% before dispatch. All payment by RTGS or Draft payable at New Delhi.',
        'VALIDITY: This offer is valid for 30 days from the date of issue.',
        "WARRANTY: Machine will be free of defective materials and faulty workmanship for a period of twelve months from the date of dispatch from the Company's premises. Electrical, electronic, drives, motors, rubber, belts, hoses, hydraulic, pneumatic, glass and acrylic parts are not covered. Liability is limited to replacement of defective parts or workmanship.",
        "INSTALLATION & TRAINING: Installation and training will be provided by our engineers. Buyer bears air fare, hotel stay, food and local conveyance for the engineers' stay.",
        "AFTER SALES SERVICE: During the 12-month warranty period, buyer bears air fare, hotel stay, food and local conveyance for the engineers' stay.",
        'PRIVACY POLICY: Customer details, specifications and documents shared with Bajaj Holographics are used only for preparing this quotation, order processing and related communication. Information will not be sold or shared with third parties, except as required for delivery, installation, payment or by law.',
    ]),

    'default_exclusions' => implode("\n", [
        "Testing equipment's",
        'Raw materials',
        'Machine wiring',
        'Air compressor',
    ]),

    'terms_presets' => [
        'machine' => [
            'label' => 'Machine',
            'terms' => implode("\n", [
                'PRICES: Above offered prices are Ex-Works. Packing charges as actual value.',
                'DELIVERY: 12-14 weeks after confirmation of order along with advance.',
                'PAYMENT: 60% advance, 40% before dispatch. All payment by RTGS or Draft payable at New Delhi.',
                'VALIDITY: This offer is valid for 30 days from the date of issue.',
                "WARRANTY: Machine will be free of defective materials and faulty workmanship for a period of twelve months from the date of dispatch from the Company's premises. Electrical, electronic, drives, motors, rubber, belts, hoses, hydraulic, pneumatic, glass and acrylic parts are not covered. Liability is limited to replacement of defective parts or workmanship.",
                "INSTALLATION & TRAINING: Installation and training will be provided by our engineers. Buyer bears air fare, hotel stay, food and local conveyance for the engineers' stay.",
                "AFTER SALES SERVICE: During the 12-month warranty period, buyer bears air fare, hotel stay, food and local conveyance for the engineers' stay.",
                'PRIVACY POLICY: Customer details, specifications and documents shared with Bajaj Holographics are used only for preparing this quotation, order processing and related communication. Information will not be sold or shared with third parties, except as required for delivery, installation, payment or by law.',
            ]),
            'exclusions' => implode("\n", [
                "Testing equipment's",
                'Raw materials',
                'Machine wiring',
                'Air compressor',
            ]),
        ],

        'product' => [
            'label' => 'Product',
            'terms' => implode("\n", [
                'PRICES: Above offered prices are Ex-Works and exclusive of GST. GST will be charged as applicable.',
                'DELIVERY: Within 7-10 working days from confirmation of order and receipt of advance payment.',
                'PAYMENT: 100% advance along with order, by RTGS/NEFT or Draft payable at New Delhi.',
                'VALIDITY: This quotation is valid for 15 days from the date of issue.',
                'PACKING & FORWARDING: Packing charges extra as actual. Transportation will be arranged at buyer\'s cost unless stated otherwise.',
                'QUALITY: Products are manufactured as per approved samples and standard specifications. Minor variation in colour, size and finish may occur.',
                'CLAIMS: Any shortage or transit damage must be reported in writing within 48 hours of receipt of goods.',
                'RETURN: Customised or printed products are not returnable or exchangeable.',
                'PRIVACY POLICY: Customer details, specifications and documents shared with Bajaj Holographics are used only for preparing this quotation, order processing and related communication. Information will not be sold or shared with third parties, except as required for delivery, installation, payment or by law.',
            ]),
            'exclusions' => implode("\n", [
                'Transportation and unloading',
                'Installation charges',
                'Any item not mentioned in this quotation',
            ]),
        ],

        'sports' => [
            'label' => 'Sports',
            'terms' => implode("\n", [
                'PRICES: Above offered prices are Ex-Works and exclusive of GST. Packing charges as actual value.',
                'DELIVERY: 15-20 working days from confirmation of order and receipt of advance payment.',
                'PAYMENT: 50% advance along with order, balance 50% before dispatch. All payment by RTGS/NEFT or Draft payable at New Delhi.',
                'VALIDITY: This quotation is valid for 30 days from the date of issue.',
                'DESIGN APPROVAL: Production starts only after the buyer approves the final design, artwork and specifications in writing.',
                'QUANTITY TOLERANCE: A variation of +/- 5% in quantity is acceptable and will be billed as per actual supply.',
                'QUALITY: Products will be manufactured as per approved design. Slight variation in colour and finish due to material and printing process may occur.',
                'CLAIMS: Shortage or damage must be reported in writing within 48 hours of receipt of goods, with photographs.',
                'RETURN: Customised sports items are not returnable or exchangeable.',
                'PRIVACY POLICY: Customer details, specifications and documents shared with Bajaj Holographics are used only for preparing this quotation, order processing and related communication. Information will not be sold or shared with third parties, except as required for delivery, installation, payment or by law.',
            ]),
            'exclusions' => implode("\n", [
                'Artwork and design charges (if not included)',
                'Transportation and insurance',
                'Any item not mentioned in this quotation',
            ]),
        ],
    ],
];