<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Models\Property;
use App\Models\Tenant;
use App\Models\TenantDocument;
use App\Models\User;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Stichoza\GoogleTranslate\GoogleTranslate;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Cache;

class ContractRenewalController extends Controller
{
    public function index($tenantId)
    {
      $user = \Auth::user(); 

        if (!$user) {
            return redirect('/login');
        }
        if (\Auth::user()->can('manage tenant')) {
            $tenant = Tenant::where('id', $tenantId)
                ->with(['user', 'units'])
                ->first();
                
                 // **Step 2: Cache Settings for Performance**
                $settings = Cache::remember('settings', 60, function () {
                  return Setting::pluck('value', 'name');
              });

            // $settings = Setting::all();
            $emailSetting = Setting::where('name', 'company_email')->value('value');

            $phoneNumber = Setting::where('name', 'company_phone')->value('value');

            if (!$tenant) {
                return redirect()->back()->with('error', __('Tenant not found!'));
            }

            // Initialize Google Translate to Arabic
            $translator = new GoogleTranslate('ar');

            // Translate labels
            $translations = [
                'tenantNameArabic' => $translator->translate('Tenant Name'),
                'tenantDetailArabic' => $translator->translate('Tenant'),
                'CountryArabic' => $translator->translate('Country'),
                'licencenoArabic' => $translator->translate('LICENSE NO'),
                'poboxArabic' => $translator->translate('P.O. BOX'),
                'ContactNoArabic' => $translator->translate('Contact No'),
                'EmailArabic' => $translator->translate('Email'),
                'lessorArabic' => $translator->translate('LESSOR'),
                'lessornameArabic' => $translator->translate('LESSOR NAME'),
                'plotnoArabic' => $translator->translate('PLOT NO'),
                'MAKANINOArabic' => $translator->translate('MAKANI NO'),
                'landareaArabic' => $translator->translate('LAND AREA'),
                'unitContractdetailArabic' => $translator->translate('Contract Details'),
                'unitStartDateArabic' => $translator->translate('Start Date'),
                'unitEndDateArabic' => $translator->translate('End Date'),
                'starbrandArabic' => $translator->translate('Star Brand Real Estate'),
                'paymentdetailArabic' => $translator->translate('Payment Details'),
                'SecurityDepositArabic' => $translator->translate('Security Deposit'),
                'AgreementtermsArabic' => $translator->translate('Agreement terms'),

                'circleArabic' => $translator->translate('We CIRCLE POINT BUSINESS CENTER would like to inform
                                you that the following contract terms have been added'),
                'term1Arabic' => $translator->translate('1. After the end of the lease contract, the tenant is obligated to
                  deliver the property subject to the contract in the same
                  condition that the property was in at the time of the contract'),

                'term2Arabic' => $translator->translate('2.If the tenant delays payment on the due date and cannot be
                    reached for 5 Days , the center has the right to terminate the
                    contract and disposing of the items in the oce without
                    recourse to the tenant'),

                'term3Arabic' => $translator->translate('3.In the event of contract termination before its completion
                     date the tenant is obligated to pay an additional 3 months
                     rent . Vacate notice will be in eect after approval of Dubai
                     Land department in addition to transferring the license
                     location if the address is within the center'),

                'term4Arabic' => $translator->translate('4.The tenant must notify the owner of their intention to vacate
                     or renew the oce at least two months before the contract
                     expiration date'),

                'term5Arabic' => $translator->translate('5. The center retains a spare key copy for each oce for
                  emergency purposes. If the tenant wishes to change the
                  oce lock, they must inform the centers management and
                  provide a new key copy'),

                'term6Arabic' => $translator->translate('6.At the end of the contract between the owner and the tenant,
                     the tenant must notify us of their request to vacate the oce
                     and return the oce key.'),

                'term7Arabic' => $translator->translate('7. The Tenant is not allowed to use the rental premise for any
                  purpose that is deemed illegal or immoral'),

                'term8Arabic' => $translator->translate('8.Renewal of tenancy is at the discretion of the Landlord. If the
                  tenant does not renew the tenancy on expiry date he will have to pay the rent as demanded'),

                'term9Arabic' => $translator->translate('9.The tenant must pay the rent amount in the manner and dates agreed.'),

                'term10Arabic' => $translator->translate('10. Returned Cheques: In the event of Tenants Rental Cheques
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
                  negotiations or discussions applicable'),

                'term11Arabic' => $translator->translate('11.In the event of early termination of the Lease Agreement by
                     the Tenant before the agreed completion date, the following
                     conditions shall apply:
                     a) The Tenant shall be required to cancel the Ejari contract
                     for the leased property and update the business address
                     in the Tenants trade license .
                     b) The Tenant shall pay the balance of the rent amount from
                     the last paid date up to the date of termination of the
                     Lease Agreement.
                     c) The Tenant shall be liable to pay a penalty equivalent to 3
                     months rent for terminating the contract prior to the
                     agreed contract completion date'),

                'term12Arabic' => $translator->translate('12. The Tenant agrees to utilize the oces for commercial
                  purposes of his own. Tenant is not allowed to sublease to a
                  third party'),

                'term13Arabic' => $translator->translate('13. The tenant undertakes not to make any amendments,
                     modifications or addendums to the premises subject of the
                     contract without obtaining the landlords written approval,
                     the tenant shall be liable for any damages or failure due to
                     that.'),

                'term14Arabic' => $translator->translate('14. Tenancy contract parties declare all mentioned emails
                  addresses and phone numbers are correct, all formal and
                  legal notifications will be sent to those addresses in case of
                  dispute between parties'),

                'term15Arabic' => $translator->translate('15. Amending the lease contract data: 250 dirhams.'),

                'term16Arabic' => $translator->translate('16. If the Tenant does not wish to renew the rental agreement,
                  he must notify the landlord in writing 60 Days in advance
                  and must clear all the dues, before leaving the leased
                  premise. Failing to notify 60 days prior the renewal will lead
                  to payment of 2 months rental by Tenant, upon exiting the
                  property.'),

                'term17Arabic' => $translator->translate('17. All notices and inquiries by the Tenant shall be addressed to
                the Landlord in writing.'),

                'term18Arabic' => $translator->translate('18. If the Tenant breaches any of the terms mentioned herein,
                     the Landlord has the right to terminate the Tenancy Contract,
                     with prior warning notice of 15 days to take necessary
                     rectification action by the Tenant. If the Tenant fails to take
                     the necessary action within 15 days, the Landlord will
                     terminate the Tenancy Contract immediately.'),

                'term19Arabic' => $translator->translate('19. Release from Police Case = Dh 750.00'),

                'term20Arabic' => $translator->translate('20. If the tenants rental cheque bounces, access to the oce
                  premises will be immediately blocked, and the lessor
                  reserves the right to lease the oce premises to other
                  parties without further notice.'),

                'term21Arabic' => $translator->translate('21. Smoking and sleeping is not allowed and if get caught strict
                actions will be taken as per UAE law and policies.'),

            ];

            // Translate tenant details
            $tenantData = [
                'firstNameInArabic' => $translator->translate($tenant->user->first_name_arabic ?? 'N/A'),
                'lastNameInArabic' => $translator->translate($tenant->user->last_name_arabic ?? 'N/A'),
                'emailInArabic' => $translator->translate($tenant->user->email ?? 'N/A'),
                'countryInArabic' => $translator->translate($tenant->country ?? 'N/A'),
                'unitnameInArabic' => $translator->translate($tenant->units->name ?? 'N/A'),
                'licenseissueInArabic' => $translator->translate($tenant->license_issue ?? 'N/A'),

            ];

            $admin_logo = 'logo.png'; 

            $logoPath = asset('storage/upload/logo/' . $admin_logo);
        
              $data = array_merge([
                'admin_logo' => $admin_logo,
                'logoPath' => asset('storage/upload/logo/' . $admin_logo),
                'tenant' => $tenant,
                'currentDate' => Carbon::now()->format('d/m/Y'),
                'emailSetting' => $emailSetting,
                'phoneNumber' => $phoneNumber,

            ], $translations, $tenantData);

            // If PDF download is requested
            if (request()->has('download')) {
                $pdf = Pdf::loadView('contract_renewal.index', $data);

                $pdf->setPaper('A4', 'portrait');
                // $pdf->set_option('isRemoteEnabled', true);

                // $pdf->getDomPDF()->getOptions()->set('defaultFont', 'Amiri');
                $pdf->getDomPDF()->getOptions()->set('isHtml5ParserEnabled', true);
                $pdf->getDomPDF()->getOptions()->set('isRtlEnabled', true);
                $pdf->getDomPDF()->getOptions()->set('isPhpEnabled', true);
                // $pdf->setOption('margin-top', '30mm');
                // $pdf->setOption('margin-bottom', '20mm');

                // Enable the header and footer on every page
                // $pdf->getDomPDF()->getCanvas()->page_text(540, 770, "Page {PAGE_NUM} of {PAGE_COUNT}", null, 12, array(0,0,0));


                return $pdf->stream('tenancy_contract.pdf');
            }

            return view('contract_renewal.index', $data);
        }

        return redirect()->back()->with('error', __('Permission Denied!'));
    }

}
