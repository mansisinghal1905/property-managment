<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Contact;
use App\Models\Custom;
use App\Models\Expense;
use App\Models\Invoice;
use App\Models\InvoicePayment;
use App\Models\Maintainer;
use App\Models\MaintenanceRequest;
use App\Models\NoticeBoard;
use App\Models\PackageTransaction;
use App\Models\Property;
use App\Models\PropertyUnit;
use App\Models\Support;
use App\Models\Tenant;
use App\Models\User;
use App\Models\FAQ;
use App\Models\Page;
use App\Models\HomePage;

use Carbon\Carbon;
use Carbon\CarbonPeriod;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        if (\Auth::check()) {

            $result['totalNote'] = NoticeBoard::where('parent_id', parentId())->count();
            $result['totalContact'] = Contact::where('parent_id', parentId())->count();


            if (\Auth::user()->type == 'tenant') {
                $tenant = Tenant::where('user_id', \Auth::user()->id)->first();
                if (!empty($tenant)) {
                    $result['totalInvoice'] = Invoice::where('property_id', $tenant->property)->where('unit_id', $tenant->unit)->count();
                    $result['unit'] = PropertyUnit::find($tenant->unit);
                } else {
                    $result['totalInvoice'] = 0;
                    $result['unit'] = '';
                }


                return view('dashboard.tenant', compact('result', 'tenant'));
            }

            if (\Auth::user()->type == 'maintainer') {
                $maintainer = Maintainer::where('user_id', \Auth::user()->id)->first();
                $result['totalRequest'] = MaintenanceRequest::where('maintainer_id', \Auth::user()->id)->count();
                $result['todayRequest'] = MaintenanceRequest::whereDate('request_date', '=', date('Y-m-d'))->where('maintainer_id', \Auth::user()->id)->count();

                return view('dashboard.maintainer', compact('result', 'maintainer'));
            }

            $result['totalProperty'] = Property::where('parent_id', parentId())->count();
            $result['totalUnit'] = PropertyUnit::where('parent_id', parentId())->count();
            $result['totalIncome'] = InvoicePayment::where('parent_id', parentId())->sum('amount');
            $result['totalExpense'] = Expense::where('parent_id', parentId())->sum('amount');
            $result['recentProperty'] = Property::where('parent_id', parentId())->orderby('id', 'desc')->limit(5)->get();
            $result['recentTenant'] = Tenant::where('parent_id', parentId())->orderby('id', 'desc')->limit(5)->get();
            $result['incomeExpenseByMonth'] = $this->incomeByMonth();
            $result['settings'] = settings();

            // OCCUPANCY DASHBOARD
            $result['rentedUnits'] = PropertyUnit::where('status', 'rented')->count();
            $result['availableUnits'] = PropertyUnit::where('status', 'available')->count();
            $result['bookedUnits'] = PropertyUnit::where('status', 'booked')->count();
            $result['terminatedUnits'] = PropertyUnit::where('status', 'terminated')->count();

            $result['totalUnits'] = PropertyUnit::count();
            $result['occupiedUnits'] = Tenant::whereNotNull('unit')->count();
            $result['vacantUnits'] = $result['totalUnits'] - $result['occupiedUnits'];
            // dd($result['occupiedUnits']);
            $today = Carbon::today();
            $result['expiredUnits'] = Tenant::where('lease_end_date', '<', $today)->count();

            $days30 = $today->copy()->addDays(30);
            $days60 = $today->copy()->addDays(60);
            $days90 = $today->copy()->addDays(90);
    
            // Expiring in next 30, 60, 90 days
            $result['expiring30'] = Tenant::whereBetween('lease_end_date', [$today, $days30])->count();
            $result['expiring60'] = Tenant::whereBetween('lease_end_date', [$today, $days60])->count();
            $result['expiring90'] = Tenant::whereBetween('lease_end_date', [$today, $days90])->count();
    
            $result['tenants'] = Tenant::with('units')->get();
            // dd($result['tenants']);
           
            $units = PropertyUnit::with('tenant')->get();
           

            // $total = RentalPayment::sum('amount');
            $result['unearned'] = Tenant::where('status', 'unearned')->sum('amount');
            $result['earned'] = Tenant::where('status', 'earned')->sum('amount');
            $result['clearedPdc'] = Tenant::where('payment_type', 'pdc')
                     ->where('status', 'cleared')
                     ->sum('amount');
            $result['unclearedPdc'] = Tenant::where('payment_type', 'pdc')
                     ->where('status', 'pending')
                     ->sum('amount');
            $result['bouncedPdc'] = Tenant::where('payment_type', 'pdc')
                     ->where('status', 'bounced')
                     ->sum('amount');

            $result['totalCheques'] = Tenant::count();
            $result['totalCleared'] = Tenant::where('status', 'cleared')->count();
            $result['totalUpcoming'] = Tenant::where('status', 'pending')
                                        ->whereDate('lease_end_date', '>=', now()) // Upcoming cheques
                                        ->count();
            $result['totalBounced'] = Tenant::where('status', 'bounced')->count();



            $from = $request->from ? Carbon::parse($request->from) : Carbon::now()->startOfYear();
            $to = $request->to ? Carbon::parse($request->to) : Carbon::now()->endOfYear();
        
            $tenants = Tenant::where(function ($query) use ($from, $to) {
                $query->whereBetween('lease_start_date', [$from, $to])
                      ->orWhereBetween('lease_end_date', [$from, $to])
                      ->orWhere(function($q) use ($from, $to) {
                          $q->where('lease_start_date', '<', $from)
                            ->where('lease_end_date', '>', $to);
                      });
            })->get();
        
            $monthly = [];        // Example: '2025-01' => 5000
            $quarterly = [];      // Example: 'Q1-2025' => 15000
            $halfYearly = [];     // Example: 'H1-2025' => 30000
            $yearly = [];         // Example: '2025' => 60000
        
            foreach ($tenants as $tenant) {
                $leaseStart = Carbon::parse($tenant->lease_start_date);
                $leaseEnd = Carbon::parse($tenant->lease_end_date);
        
                // Total lease duration in months
                $totalMonths = $leaseStart->diffInMonths($leaseEnd) + 1;
                if ($totalMonths <= 0) continue;
        
                // Rent per month
                $monthlyRent = $tenant->amount / $totalMonths;
        
                // Limit period within the filter range
                $start = $leaseStart->greaterThan($from) ? $leaseStart : $from;
                $end = $leaseEnd->lessThan($to) ? $leaseEnd : $to;
        
                $period = CarbonPeriod::create($start->startOfMonth(), '1 month', $end->startOfMonth());
        
                foreach ($period as $month) {
                    $monthKey = $month->format('Y-m');
                    $year = $month->format('Y');
                    $quarterKey = 'Q' . $month->quarter . '-' . $year;
                    $halfKey = ($month->month <= 6 ? 'H1' : 'H2') . '-' . $year;
        
                    $monthly[$monthKey] = ($monthly[$monthKey] ?? 0) + $monthlyRent;
                    $quarterly[$quarterKey] = ($quarterly[$quarterKey] ?? 0) + $monthlyRent;
                    $halfYearly[$halfKey] = ($halfYearly[$halfKey] ?? 0) + $monthlyRent;
                    $yearly[$year] = ($yearly[$year] ?? 0) + $monthlyRent;
                }
            }
            
            return view('dashboard.index', compact('result','units','monthly', 'quarterly', 'halfYearly', 'yearly'));
        } else {
            if (!file_exists(setup())) {
                header('location:install');
                die;
            } else {
                $landingPage = getSettingsValByName('landing_page');
                if ($landingPage == 'on') {

                    $menus = Page::where('enabled', 1)->get();
                    $FAQs = FAQ::where('enabled', 1)->get();
                    return view('layouts.landing', compact('menus', 'FAQs'));
                } else {
                    return redirect()->route('login');
                }
            }
        }
    }

    public function incomeByMonth()
    {
        $start = strtotime(date('Y-01'));
        $end = strtotime(date('Y-12'));

        $currentdate = $start;

        $payment = [];
        while ($currentdate <= $end) {
            $payment['label'][] = date('M-Y', $currentdate);

            $month = date('m', $currentdate);
            $year = date('Y', $currentdate);
            $payment['income'][] = InvoicePayment::where('parent_id', parentId())->whereMonth('payment_date', $month)->whereYear('payment_date', $year)->sum('amount');
            $payment['expense'][] = Expense::where('parent_id', parentId())->whereMonth('date', $month)->whereYear('date', $year)->sum('amount');
            $currentdate = strtotime('+1 month', $currentdate);
        }

        return $payment;
    }
}
