<?php
if (!defined('ABSPATH')) exit;

// We expect $prescription, $patient, and $chamber to be available via the include context
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php _e('Prescription', 'doctor-chamber'); ?> - <?php echo esc_html($patient->full_name); ?></title>
    <style>
        @page { size: A4; margin: 0; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif, 'SolaimanLipi'; margin: 0; padding: 0; background: #fff; color: #1e293b; line-height: 1.5; }
        .prescription-container { width: 210mm; min-height: 297mm; margin: 0 auto; padding: 20mm; box-sizing: border-box; display: flex; flex-direction: column; position: relative; }
        
        .header { display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 2px solid #334155; padding-bottom: 20px; margin-bottom: 0; }
        .doctor-info { width: 50%; }
        .doctor-info h1 { margin: 0; font-size: 24px; color: #1e3a8a; }
        .doctor-info p { margin: 2px 0; font-size: 13px; color: #475569; }
        
        .specialization { width: 35%; text-align: right; background: #f1f5f9; padding: 10px; border-radius: 10px; border-left: 5px solid #1e3a8a; }
        .specialization p { margin: 0; font-weight: 700; font-size: 14px; color: #1e3a8a; }
        .timing { font-size: 11px; margin-top: 10px; color: #64748b; }

        .patient-bar { display: flex; justify-content: space-between; background: #fefce8; border-bottom: 1px solid #e2e8f0; padding: 10px 20px; font-size: 14px; font-weight: 600; }
        
        .main-content { flex-grow: 1; display: flex; min-height: 200mm; }
        .sidebar { width: 30%; border-right: 1px solid #cbd5e1; padding: 20px 15px; background: #f8fafc; }
        .rx-area { width: 70%; padding: 20px 25px; position: relative; }
        
        .rx-symbol { font-size: 32px; font-weight: 800; font-family: serif; color: #1e3a8a; margin-bottom: 20px; }
        
        .diag-section { margin-bottom: 30px; }
        .diag-section h4 { text-transform: uppercase; font-size: 11px; color: #64748b; margin-bottom: 5px; border-bottom: 1px solid #e2e8f0; padding-bottom: 3px; }
        .diag-text { font-size: 14px; white-space: pre-wrap; }

        .medicine-list { list-style: none; padding: 0; }
        .medicine-item { margin-bottom: 20px; }
        .medicine-name { font-weight: 700; font-size: 16px; color: #0f172a; }
        .medicine-details { font-size: 13px; color: #475569; display: flex; gap: 15px; margin-top: 5px; }
        .medicine-details span { background: #f1f5f9; padding: 2px 8px; border-radius: 4px; border: 1px solid #e2e8f0; }

        .footer { border-top: 3px solid #1e3a8a; background: #1e3a8a; color: #fff; padding: 15px 20px; border-radius: 0 0 10px 10px; margin-top: auto; }
        .footer h4 { margin: 0 0 5px 0; font-size: 16px; text-transform: uppercase; }
        .footer p { margin: 0; font-size: 12px; opacity: 0.9; line-height: 1.4; }

        .watermark { position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%) rotate(-30deg); font-size: 120px; color: rgba(226, 232, 240, 0.4); font-weight: 800; pointer-events: none; z-index: 0; text-transform: uppercase; white-space: nowrap; }

        @media print {
            body { background: none; }
            .prescription-container { margin: 0; border: none; box-shadow: none; width: 100%; height: 100vh; }
            .no-print { display: none; }
        }

        .print-btn-overlay { position: fixed; top: 20px; right: 20px; z-index: 1000; }
        .dc-btn { background: #1e3a8a; color: #fff; border: none; padding: 10px 20px; border-radius: 8px; cursor: pointer; font-weight: 600; display: flex; align-items: center; gap: 8px; box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1); }
    </style>
</head>
<body>
    <?php
    $settings = get_option('dc_prescription_settings', [
        'doctor_name'     => 'ডা: মো: তোজাম্মেল হক',
        'credentials'     => "এম.বি.বি.এস, বিসিএস (স্বাস্থ্য)\nএফসিপিএস (গ্যাস্ট্রোএন্টারোলজি) থিসিস\nশেখ রাসেল গ্যাস্ট্রো-লিভার ইনস্টিটিউট ও হাসপাতাল\nমহাখালী, ঢাকা।",
        'specialization'  => "মেডিসিন, গ্যাস্ট্রিক, লিভার পরিপাকতন্ত্র\nও অগ্ন্যাশয় চিকিৎসক",
        'timing_info'     => "রোগী দেখার সময়: প্রতি শুক্রবার সকাল ১১টা থেকে সন্ধ্যা ৭টা পর্যন্ত।",
        'chamber_name'    => "জামালপুর পপুপার হাসপাতাল (প্রা:)",
        'chamber_info'    => "পাঁচ রাস্তার মোড় রেলক্রসিং থেকে ২০০ গজ পশ্চিম পার্শ্বে, ৯ তলা ভবন, শেখের ভিটা, জামালপুর।",
        'contact_numbers' => "০১৭৮৮-৯৯০৮৪৪, ০১৬১১-১৯০৮৪৪",
        'watermark_text'  => "JPH"
    ]);
    ?>

    <div class="print-btn-overlay no-print">
        <button class="dc-btn" onclick="window.print()">
            <span class="dashicons dashicons-printer"></span> Print Prescription
        </button>
    </div>

    <div class="prescription-container">
        <div class="watermark"><?php echo esc_html($settings['watermark_text']); ?></div>
        
        <div class="header">
            <div class="doctor-info">
                <h1><?php echo esc_html($settings['doctor_name']); ?></h1>
                <div style="font-size: 13px; color: #475569; margin-top: 5px;">
                    <?php echo nl2br(esc_html($settings['credentials'])); ?>
                </div>
            </div>
            <div class="specialization">
                <p><?php echo nl2br(esc_html($settings['specialization'])); ?></p>
                <div class="timing">
                    <?php echo esc_html($settings['timing_info']); ?>
                </div>
            </div>
        </div>

        <div class="patient-bar">
            <div>রোগীর নাম : <?php echo esc_html($patient->full_name); ?></div>
            <div>বয়স : <?php echo esc_html($patient->age); ?> Years</div>
            <div>তারিখ : <?php echo date('d/m/Y', strtotime($prescription->created_at)); ?></div>
        </div>

        <div class="main-content">
            <div class="sidebar">
                <div class="diag-section">
                    <h4>Symptoms / Findings</h4>
                    <div class="diag-text"><?php echo esc_html($prescription->diagnosis); ?></div>
                </div>
                
                <div class="diag-section">
                    <h4>Clinical Notes</h4>
                    <div class="diag-text"><?php echo esc_html($prescription->notes); ?></div>
                </div>
            </div>
            
            <div class="rx-area">
                <div class="rx-symbol">R<sub>x</sub></div>
                
                <ul class="medicine-list">
                    <?php 
                    $medicines = json_decode($prescription->medicines, true);
                    if ($medicines) :
                        foreach ($medicines as $med) : 
                            if (empty($med['name'])) continue;
                    ?>
                        <li class="medicine-item">
                            <div class="medicine-name"><?php echo esc_html($med['name']); ?></div>
                            <div class="medicine-details">
                                <span><?php echo esc_html($med['dosage']); ?></span>
                                <i>-</i>
                                <span><?php echo esc_html($med['duration']); ?></span>
                            </div>
                        </li>
                    <?php 
                        endforeach; 
                    endif;
                    ?>
                </ul>
            </div>
        </div>

        <div class="footer">
            <h4>চেম্বার : <?php echo esc_html($settings['chamber_name']); ?></h4>
            <p><?php echo nl2br(esc_html($settings['chamber_info'])); ?></p>
            <p>অগ্রিম সিরিয়ালের জন্য : <?php echo esc_html($settings['contact_numbers']); ?></p>
        </div>
    </div>
</body>
</html>
