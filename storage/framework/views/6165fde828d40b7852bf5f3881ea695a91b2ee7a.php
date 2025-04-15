

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tenancy Contract</title>
    
    <link rel="stylesheet" href="http://localhost/property-managment/assets/fonts/fontawesome.css" />
    <style>
    @font-face {
        font-family: 'DejaVu Sans';
        src: url('<?php echo e(storage_path("fonts/DejaVuSans.ttf")); ?>');
    }
   
    body {
        font-family: "DejaVu Sans", sans-serif;
        margin: 0;
        padding: 0;
        line-height: 1.5;
        /* font-size: 12px; */
        padding-top: 120px; /* Should match @page margin-top */
        padding-bottom: 60px;
    }
    
    /* Page margins to accommodate header/footer */
    @page {
        margin-top: 120px;
        margin-bottom: 60px;
        margin-left: 30px;
        margin-right: 30px;
    }

    /* Header - appears on every page */
    .pdf-header {
        position: fixed;
        top: -100px;
        left: 0;
        right: 0;
        height: 100px;
        text-align: center;
        /* border-bottom: 2px solid #007bff; */
        background: white;
        /* z-index: 1000; */
    }

    /* Footer - appears on every page */
    .pdf-footer {
        position: fixed;
        bottom: 0px;
        left: 0;
        right: 0;
        /* height: 40px; */
        text-align: center;
        background: white;
    }

    .tenancy-footer .footer-left-sec,
    .tenancy-footer .footer-right-sec {
        width: 100%;
    }

    .tenancy-footer strong {
        width: 100%;
        display: block;
    }

    /* Main content container */
    .tenancy-container {
        margin-top: 40px !important;
        padding-top: 60px;
        padding-bottom: 60px;
        max-width: 1300px;
        display: block;
        margin: 20px auto;
    }

    /* Section styles */
    .section-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 30px;
        page-break-inside: avoid;
    }

    .section-table th, .section-table td {
        border: 1px solid #000;
        padding: 8px;
        text-align: left;
        vertical-align: top;
        font-size: 14px;
    }

    .sec-title-bar {
        background: #007bff;
        color: white;
        padding: 8px;
        text-align: left;
        font-weight: bold;
    }

    .right-title {
        text-align: right;
    }

    .border-none-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 20px;
    }

    .arabi-right-style {
        text-align: right !important;
        direction: rtl;
        font-family: 'DejaVu Sans', sans-serif;
    }

    .company-logo img {
        max-width: 150px;
        height: auto;
    }

    /* Prevent breaking inside important rows */
    .no-break {
        page-break-inside: avoid;
        page-break-after: auto;
    }
    
    .text-center {
        text-align: center;
    }
    
    .text-right {
        text-align: right;
    }
    
    .text-left {
        text-align: left;
    }
    
    .bg-gray {
        background-color: #f5f5f5;
    }
    
    .signature-area {
        margin-top: 50px;
    }
    
    .signature-line {
        border-top: 1px solid #000;
        width: 200px;
        display: inline-block;
        margin-top: 40px;
    }
    
    .page-break {
        page-break-after: always;
        margin-top: 50px;
    }
    
    .full-width {
        width: 100%;
    }
    
    .terms-content {
        padding: 5px;
    }
    
    .terms-title {
        font-weight: bold;
        margin-bottom: 5px;
    }
    
    /* Download button styles */
    .download-btn-container {
        margin-bottom: 10px;
    width: 100%;
    text-align: right;
    }
    
    .download-btn {
        display: inline-block;
        padding: 8px 15px;
        background-color: #007bff;
        color: white;
        text-decoration: none;
        border-radius: 4px;
        font-size: 14px;
    }
    
    .download-btn:hover {
        background-color: #0056b3;
    }
    .pdf-header table.border-none-table, .pdf-footer table {
    max-width: 1300px;
    /* display: block; */
    margin: auto;
}
    </style>
    
</head>
<body>

   <!-- Header that will appear on every page -->
    <div class="pdf-header">
        <table class="border-none-table">
            <tr>
                <td width="30%">
                    <img src="data:image/png;base64,<?php echo e(base64_encode(file_get_contents($logoPath))); ?>" alt="Logo" class="company-logo"/>
                </td>
                <td width="70%" style="text-align: center;">
                    <h3><?php echo e($starbrandArabic); ?></h3>
                    <h3>Star Brand Real Estate</h3>
                    <h2 style="margin: 0;">Tenancy Contract</h2>
                    <p style="margin: 5px 0 0;"><?php echo e($currentDate); ?></p>
                </td>
            </tr>
        </table>
    </div>

    <!-- Footer that will appear on every page -->
    <div class="pdf-footer tenancy-footer">
        <table width="100%">
            <tr>
                <td width="50%" style="text-align:left;">
                    <strong>Lessor, On Behalf of:</strong> Star Brand Real Estate
                </td>
                <td width="50%" style="text-align:right;">
                    <strong>Lessee, On Behalf of:</strong> <?php echo e($tenant->user->first_name); ?> <?php echo e($tenant->user->last_name); ?>

                </td>
            </tr>
            <!-- <tr>
                <td colspan="2" style="text-align: center; padding-top: 5px;">
                    Page <span class="page-number"></span>
                </td>
            </tr> -->
        </table>
    </div>
  
   <div class="tenancy-container">
   <div class="download-btn-container">
        <a href="<?php echo e(route('tenant.get', ['id' => $tenant->id, 'download' => true])); ?>" class="download-btn">
            Download PDF
        </a>
    </div>
       <!-- Lessor Section -->
       <table class="section-table lessor-sec no-break">
            <tbody>
                <tr>
                    <th colspan="4" class="sec-title-bar">LESSOR</th>
                    <th colspan="2" class="sec-title-bar right-title"><?php echo e($lessorArabic); ?></th>
                </tr>
                <tr>
                    <td><strong>LESSOR NAME</strong></td>
                    <td colspan="2">Star Brand Real Estate</td>
                    <td colspan="2"><?php echo e($starbrandArabic); ?></td>
                    <td><?php echo e($lessornameArabic); ?></td>
                </tr>
                <tr>
                    <td><strong>LAND AREA</strong></td>
                    <td colspan="2">AL ARIF SHIPPING BUILDING - Port Saeed - Dubai</td>
                    <td colspan="2">ﺪيﻌﺳرﻮﺑ - ﻦﺤﺸﻠﻟ رفﺎﻌﻟا ﻪيﺎﻨﺑ</td>
                    <td><?php echo e($landareaArabic); ?></td>
                </tr>
                <tr>
                    <td><strong>PLOT NO.</strong></td>
                    <td>301-0</td>
                    <td><strong><?php echo e($plotnoArabic); ?></strong></td>
                    <td><strong>MAKANI NO.</strong></td>
                    <td>32418 94148</td>
                    <td><?php echo e($MAKANINOArabic); ?></td>
                </tr>
                <tr>
                    <td><strong>E-MAIL</strong></td>
                    <td colspan="2"><?php echo e($emailSetting); ?></td>
                    <td><strong>CONTACT NO.</strong></td>
                    <td colspan="2"><?php echo e($phoneNumber); ?></td>
                </tr>
            </tbody>
        </table>

      <!-- Tenant Section -->
      <?php if($tenant): ?>
      <table class="section-table tenant-sec no-break">
         <tbody>
            <tr>
                <th colspan="4" class="sec-title-bar">TENANT</th>
                <th colspan="2" class="sec-title-bar right-title"><?php echo e($tenantDetailArabic); ?></th>
            </tr>
            <tr>
                <td colspan="2"><strong>TENANT NAME / <?php echo e($tenantNameArabic); ?></strong></td>
                <td><strong>LICENSE NO<br><?php echo e($licencenoArabic); ?></strong></td>
                <td colspan="2"><strong>EMAIL / <?php echo e($CountryArabic); ?></strong></td>
                <td><strong>CONTACT NO / <?php echo e($CountryArabic); ?></strong></td>
            </tr>
            <tr>
                <td colspan="2" style="padding: 10px;">
                    <p style="background: #fafafa; padding: 5px;">
                        <?php echo e($tenant->user->first_name); ?> <?php echo e($tenant->user->last_name); ?>

                    </p>
                </td>
                <td rowspan="2">
                    <p style="background: #fafafa; padding: 5px;">
                        <?php echo e($tenant->license_no); ?>

                    </p>
                </td>
                <td rowspan="2" colspan="2">
                    <p style="background: #fafafa; padding: 5px;">
                        <?php echo e(optional($tenant->user)->email ?? 'N/A'); ?>

                    </p>
                </td>
                <td rowspan="2">
                    <p style="background: #fafafa; padding: 5px;">
                        <?php echo e(optional($tenant->user)->phone_number ?? 'N/A'); ?>

                    </p>
                </td>
            </tr>
            <tr>
                <td colspan="2" style="padding: 10px;">
                    <p style="background: #fafafa; padding: 5px;">
                        <?php echo e($firstNameInArabic); ?> <?php echo e($lastNameInArabic); ?>

                    </p>
                </td>
            </tr>
            <tr>
                <td><strong>LICENSE ISSUER:</strong></td>
                <td><?php echo e($tenant->license_issue); ?></td>
                <td><?php echo e($licenseissueInArabic); ?></td>
                <td><strong>P.O. BOX:</strong></td>
                <td><?php echo e($tenant->po_box); ?></td>
                <td><strong><?php echo e($poboxArabic); ?></strong></td>
            </tr>
         </tbody>
      </table>
      <?php else: ?>
      <p>No Tenant Found.</p>
      <?php endif; ?>

      <!-- Payment Section -->
      <?php
        $total_rent = $tenant->amount;
        $rent_duration = $tenant->rent_duration;
        $rent_per_month = ($rent_duration > 0) ? ($total_rent / $rent_duration) : 0;
      ?>

      <table class="section-table payment-sec no-break">
         <tbody>
            <tr>
                <th class="sec-title-bar">Payment Details</th>
                <th class="sec-title-bar"></th>
                <th class="sec-title-bar"></th>
                <th class="sec-title-bar right-title"><?php echo e($paymentdetailArabic); ?></th>
            </tr>
            <tr>
                <th>No. of Payments</th>
                <th>Bank Name - Cheque No. / Cash</th>
                <th>Date</th>
                <th>Amount</th>
            </tr>

            <?php if($rent_duration > 0): ?>
                <?php for($i = 1; $i <= $rent_duration; $i++): ?>
                    <tr>
                        <td><?php echo e($i); ?></td>
                        <td><?php echo e(!empty($tenant->bank_name) ? $tenant->bank_name : '-'); ?></td>
                        <td><?php echo e(!empty($tenant->created_at) ? $tenant->created_at->addMonths($i - 1)->format('d/m/Y') : '-'); ?></td>
                        <td><?php echo e(number_format($rent_per_month, 2)); ?></td>
                    </tr>
                <?php endfor; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" style="text-align: center; color: red;">
                        Rent duration must be greater than zero.
                    </td>
                </tr>
            <?php endif; ?>
            
            <tr>
                <td colspan="3"><strong>Total</strong></td>
                <td><strong><?php echo e(number_format($total_rent, 2)); ?></strong></td>
            </tr>
         </tbody>
      </table>

      <!-- Contract Details Section -->
      <table class="section-table contract-sec no-break">
         <tbody>
            <tr>
                <th colspan="3" class="sec-title-bar">Contract Details</th>
                <th colspan="3" class="sec-title-bar right-title"><?php echo e($unitContractdetailArabic); ?></th>
            </tr>
            <tr>
                <td><strong>Start Date:</strong></td>
                <td><?php echo e($tenant->lease_start_date); ?></td>
                <td><?php echo e($unitStartDateArabic); ?></td>
                <td><strong>End Date:</strong></td>
                <td><?php echo e($tenant->lease_end_date); ?></td>
                <td><?php echo e($unitEndDateArabic); ?></td>
            </tr>
            <tr>
                <td colspan="3"><strong>Unit No. / ﻢﻗ</strong></td>
                <td colspan="3"><?php echo e(!empty($tenant->units) ? $tenant->units->unit_no : '-'); ?></td>
            </tr>
            <tr>
                <td colspan="3"><strong>Security Deposit / <?php echo e($SecurityDepositArabic); ?>:</strong></td>
                <td colspan="3"><?php echo e(!empty($tenant->units) ? $tenant->units->deposit_amount : '-'); ?> AED</td>
            </tr>
         </tbody>
      </table>

        <table class="section-table lessor-sec ">
           <tbody>
              <tr>
                 <th class="sec-title-bar background-tra">Agreement terms:</th>
                 <th  class="sec-title-bar background-tra right-title"><?php echo e($AgreementtermsArabic); ?></th>
              </tr>
              <tr>
                 <td width="50%"><strong>We, CIRCLE POINT BUSINESS CENTER , would like to inform
                  you that the following contract terms have been added:</strong></td>
                 <td width="50%" class="arabi-right-style" ><?php echo e($circleArabic); ?></td>
              </tr>
              <tr>
               <td width="50%"><strong>1. After the end of the lease contract, the tenant is obligated to
                  deliver the property subject to the contract in the same
                  condition that the property was in at the time of the contract</strong></td>
                 <td width="50%" class="arabi-right-style"><?php echo e($term1Arabic); ?></td>
              </tr>
              <tr>
               <td width="50%"><strong>2. If the tenant delays payment on the due date and cannot be
                  reached for 5 Days , the center has the right to terminate the
                  contract and disposing of the items in the oce without
                  recourse to the tenant.</strong></td>
                 <td width="50%" class="arabi-right-style"><?php echo e($term2Arabic); ?></td>
              </tr>
              <tr>
                <td width="50%"><strong>3. In the event of contract termination before its completion
                     date the tenant is obligated to pay an additional 3 months
                     rent . Vacate notice will be in eect after approval of Dubai
                     Land department in addition to transferring the license
                     location if the address is within the center .</strong></td>
                  <td width="50%" class="arabi-right-style"><?php echo e($term3Arabic); ?></td>
               </tr>

               <tr>
                <td width="50%"><strong>4. The tenant must notify the owner of their intention to vacate
                     or renew the oce at least two months before the contract
                     expiration date.</strong></td>
                     <td width="50%" class="arabi-right-style"><?php echo e($term4Arabic); ?></td>

               </tr>

               <tr>
                <td width="50%"><strong>5. The center retains a spare key copy for each oce for
                  emergency purposes. If the tenant wishes to change the
                  oce lock, they must inform the center's management and
                  provide a new key copy.
                  </strong></td>
                  <td width="50%" class="arabi-right-style"><?php echo e($term5Arabic); ?></td>

               </tr>
               <tr>
                <td width="50%"><strong>6. At the end of the contract between the owner and the tenant,
                     the tenant must notify us of their request to vacate the oce
                     and return the oce key.</strong></td>
                     <td width="50%" class="arabi-right-style"><?php echo e($term6Arabic); ?></td>

               </tr>
               <tr>
                <td width="50%"><strong>7. The Tenant is not allowed to use the rental premise for any
                  purpose that is deemed illegal or immoral.</strong></td>
                  <td width="50%" class="arabi-right-style"><?php echo e($term7Arabic); ?></td>

               </tr>
               <tr>
                <td width="50%"><strong>8. Renewal of tenancy is at the discretion of the Landlord. If the
                  tenant does not renew the tenancy on expiry date he will have to pay the rent as demanded.</strong></td>
                  <td width="50%" class="arabi-right-style"><?php echo e($term8Arabic); ?></td>

               </tr>
               <tr>
                <td width="50%"><strong>9. The tenant must pay the rent amount in the manner and dates agreed.</strong></td>
                <td width="50%" class="arabi-right-style"><?php echo e($term9Arabic); ?></td>

               </tr>
               <tr>
                <td width="50%"><strong>10. Returned Cheques: In the event of Tenants Rental Cheques
                  Returned by the bank, if any, for insucient funds or for any
                  other reason, then the tenant confirms to abide by following
                  norms:
                  (A) AED 1000/- penalty will be applicable as and when the
                  cheque gets returned.
                  (B) Maximum, within Five Days of Date of Returned Cheque,
                  the cheque needs to be Honored.
                  (C) Regardless of any request letters, mails or phone calls
                  from the tenant to hold the return cheque, the landlord
                  will represent the returned cheque, latest after 5 days
                  from initial returned date.
                  (D) If the same cheque is bounced for a second time, it would
                  lead to Immediate Eviction and the tenant must vacate
                  the oces immediately without fail.
                  Note: With signing of this Tenancy Agreement, the
                  tenant agrees and confirms that there will be no
                  negotiations or discussions applicable
                  </strong></td>
                  <td width="50%" class="arabi-right-style"><?php echo e($term10Arabic); ?></td>

               </tr>
               <tr>
                <td width="50%"><strong>11.  In the event of early termination of the Lease Agreement by
                     the Tenant before the agreed completion date, the following
                     conditions shall apply:
                     a) The Tenant shall be required to cancel the Ejari contract
                     for the leased property and update the business address
                     in the Tenant's trade license .
                     b) The Tenant shall pay the balance of the rent amount from
                     the last paid date up to the date of termination of the
                     Lease Agreement.
                     c) The Tenant shall be liable to pay a penalty equivalent to 3
                     months rent for terminating the contract prior to the
                     agreed contract completion date</strong></td>
                     <td width="50%" class="arabi-right-style"><?php echo e($term11Arabic); ?></td>

               </tr>

               <tr>
                <td width="50%"><strong>12. The Tenant agrees to utilize the oces for commercial
                  purposes of his own. Tenant is not allowed to sublease to a
                  third party.</strong></td>
                  <td width="50%" class="arabi-right-style"><?php echo e($term12Arabic); ?></td>

               </tr>

               <tr>
                <td width="50%"><strong>13. The tenant undertakes not to make any amendments,
                     modifications or addendums to the premises subject of the
                     contract without obtaining the landlord's written approval,
                     the tenant shall be liable for any damages or failure due to
                     that.</strong></td>
                     <td width="50%" class="arabi-right-style"><?php echo e($term13Arabic); ?></td>

               </tr>
               <tr>
                <td width="50%"><strong>14. Tenancy contract parties declare all mentioned emails
                  addresses and phone numbers are correct, all formal and
                  legal notifications will be sent to those addresses in case of
                  dispute between parties.</strong></td>
                  <td width="50%" class="arabi-right-style"><?php echo e($term14Arabic); ?></td>

               </tr>
               <tr>
                <td width="50%"><strong>15. Amending the lease contract data: 250 dirhams.</strong></td>
                <td width="50%" class="arabi-right-style"><?php echo e($term15Arabic); ?></td>

               </tr>

               <tr>
                <td width="50%"><strong>16. If the Tenant does not wish to renew the rental agreement,
                  he must notify the landlord in writing 60 Days in advance
                  and must clear all the dues, before leaving the leased
                  premise. Failing to notify 60 days prior the renewal will lead
                  to payment of 2 months rental by Tenant, upon exiting the
                  property.</strong></td>
                  <td width="50%" class="arabi-right-style"><?php echo e($term16Arabic); ?></td>

               </tr>
               <tr>
                <td width="50%"><strong>17. All notices and inquiries by the Tenant shall be addressed to
                the Landlord in writing.</strong></td>
                <td width="50%" class="arabi-right-style"><?php echo e($term17Arabic); ?></td>

               </tr>
               <tr>
                <td width="50%"><strong>18. If the Tenant breaches any of the terms mentioned herein,
                     the Landlord has the right to terminate the Tenancy Contract,
                     with prior warning notice of 15 days to take necessary
                     rectification action by the Tenant. If the Tenant fails to take
                     the necessary action within 15 days, the Landlord will
                     terminate the Tenancy Contract immediately.</strong></td>
                     <td width="50%" class="arabi-right-style"><?php echo e($term18Arabic); ?></td>

               </tr>
               <tr>
                <td width="50%"><strong>19. Release from Police Case = Dh 750.00</strong></td>
                <td width="50%" class="arabi-right-style"><?php echo e($term19Arabic); ?></td>

               </tr>
               <tr>
                <td width="50%"><strong>20. If the tenant's rental cheque bounces, access to the oce
                  premises will be immediately blocked, and the lessor
                  reserves the right to lease the oce premises to other
                  parties without further notice.</strong></td>
                  <td width="50%" class="arabi-right-style"><?php echo e($term20Arabic); ?></td>

               </tr>
               <tr>
                <td width="50%"><strong>21. Smoking and sleeping is not allowed and if get caught strict
                actions will be taken as per UAE law and policies.</strong></td>
                <td width="50%" class="arabi-right-style"><?php echo e($term21Arabic); ?></td>

               </tr>

           </tbody>
        </table>


        <!-- <div class="tenancy-footer">
             <table class="border-none-table">
            <tbody>
                <tr>
                   <td width="50%"> <div class="footer-left-sec"><strong>Lessor, On Behalf of:</strong> Star Brand Real Estate</div></td>
                    <td width="50%">
                         <div class="footer-right-sec" ><strong>Lessee, On Behalf of:</strong><?php echo e($tenant->user->first_name); ?> <?php echo e($tenant->user->last_name); ?></div>
                      </td>
                 </tr>
            
         </tbody>
         </table>
        </div> -->
   </div>
   <script type="text/php">
    if (isset($pdf)) {
        $font = $fontMetrics->get_font("DejaVu Sans", "normal");
        $size = 10;
        
        // Footer page number
        $pageText = "Page " . $PAGE_NUM . " of " . $PAGE_COUNT;
        $pdf->text(530, 780, $pageText, $font, $size);
        
        // Add watermark or other footer content
    }
   </script>
   
   
   
</body>
</html><?php /**PATH E:\laragon\www\property-managment\resources\views/contract_renewal/index.blade.php ENDPATH**/ ?>