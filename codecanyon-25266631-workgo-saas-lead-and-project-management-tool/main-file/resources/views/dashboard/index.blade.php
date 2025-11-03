@extends('layouts.admin')

@section('page-title')
    {{__('Dashboard')}}
@endsection
@push('script-page')
<script src="{{ asset('assets/js/plugins/apexcharts.min.js') }}"></script>
    <script>
        var SalesChart = (function ()
        {
             var $chart = $('#chart-sales');

            function init($this)
            {
                var salesChart = new Chart($this, {
                    type: 'line',
                    data: {
                        labels: {!! json_encode($taskData['label']) !!},
                        datasets: {!! json_encode($taskData['dataset']) !!}
                    },
                });
                $this.data('chart', salesChart);
            };
            if ($chart.length)
            {
                init($chart);
            }
         })();


            (function () {
            var options = {
                chart: {
                    height: 230,
                    type: 'donut',
                },
                dataLabels: {
                    enabled: false,
                },
                plotOptions: {
                    pie: {
                        donut: {
                            size: '70%',
                        }
                    }
                },

                series: {!! json_encode(array_values($projectData)) !!},
                colors: ["rgb(24, 45, 189)","#f36a5b","rgb(111, 217, 67)"],
                labels: {!! json_encode($project_status) !!},
                legend: {
                    show: true
                },
                options: {
                        responsive: true,
                        legend: {
                            position: 'top',
                        },
                        animation: {
                            animateScale: true,
                            animateRotate: true
                       }
                  },
            };
            var chart = new ApexCharts(document.querySelector("#chart-doughnut"), options);
            chart.render();
        })();

        (function () {
        var options = {
            series: [{{ number_format($storage_limit, 2) }}],
            chart: {
                height: 350,
                type: 'radialBar',
                offsetY: -20,
                sparkline: {
                    enabled: true
                }
            },
            plotOptions: {
                radialBar: {
                    startAngle: -90,
                    endAngle: 90,
                    track: {
                        background: "#e7e7e7",
                        strokeWidth: '97%',
                        margin: 5, // margin is in pixels
                    },
                    dataLabels: {
                        name: {
                            show: true
                        },
                        value: {
                            offsetY: -50,
                            fontSize: '20px'
                        }
                    }
                }
            },
            grid: {
                padding: {
                    top: -10
                }
            },
            colors: ["#6FD943"],
            labels: ['Used'],
        };
        var chart = new ApexCharts(document.querySelector("#device-chart"), options);
        chart.render();
    })();

    </script>

@endpush
@section('content')
    @php
        $lead_percentage = $lead['lead_percentage'];
        $project_percentage = $project['project_percentage'];
        $client_project_budget_due_per = @$project['client_project_budget_due_per'];
        $invoice_percentage = @$invoice['invoice_percentage'];

        $label='';
        if(($lead_percentage<=15)){
            $label='text-danger';
        }else if ($lead_percentage > 15 && $lead_percentage <= 33) {
            $label='text-warning';
        } else if ($lead_percentage > 33 && $lead_percentage <= 70) {
            $label='text-primary';
        } else {
            $label='text-success';
        }

         $label1='';
        if($project_percentage<=15){
            $label1='text-danger';
        }else if ($project_percentage > 15 && $project_percentage <= 33) {
            $label1='text-warning';
        } else if ($project_percentage > 33 && $project_percentage <= 70) {
            $label1='text-primary';
        } else {
            $label1='text-success';
        }

        $label2='';
        if($invoice_percentage<=15){
            $label2='text-danger';
        }else if ($invoice_percentage > 15 && $invoice_percentage <= 33) {
            $label2='text-warning';
        } else if ($invoice_percentage > 33 && $invoice_percentage <= 70) {
            $label2='text-primary';
        } else {
            $label2='text-success';
        }

        $label3='';
        if($client_project_budget_due_per<=15){
            $label3='text-danger';
        }else if ($client_project_budget_due_per > 15 && $client_project_budget_due_per <= 33) {
            $label3='text-warning';
        } else if ($client_project_budget_due_per > 33 && $client_project_budget_due_per <= 70) {
            $label3='text-primary';
        } else {
            $label3='text-success';
        }
    @endphp

    <div class="row">
        <!-- [ sample-page ] start -->
        <div class="col-sm-12">
            <div class="row">
                <div class="col-xxl-7">
                    <div class="row">
                        <div class="col-lg-3 col-6">
                            <div class="card">
                                <div class="card-body" style="min-height: 222px;">
                                    <div class="theme-avtar bg-primary mb-3">
                                        <i class="ti ti-box"></i>
                                    </div>
                                    <h6 class="mb-3"><a href="{{route('leads.index')}}" class="dashboard-link">{{ __('Total Lead') }}</a></h6>
                                    <h3 class="mb-0">{{($lead['total_lead'] > 100) ? '99+' : $lead['total_lead']}} <span class="{{$label}} text-sm">{{$lead_percentage}}%</span></h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-6">
                            <div class="card">
                                <div class="card-body" style="min-height: 222px;">
                                    <div class="theme-avtar bg-info mb-3">
                                        <i class="ti ti-list-check"></i>
                                    </div>
                                    <h6 class="mb-3"><a href="{{route('projects.index')}}" class="dashboard-link">{{ __('Total Project') }}</a></h6>
                                    <h3 class="mb-0">{{$project['total_project']}} <span class="{{$label1}} text-sm">{{$lead_percentage}}%</span></h3>
                                </div>
                            </div>
                        </div>
                        @if(Auth::user()->type =='company' || Auth::user()->type =='client')
                            <div class="col-lg-3 col-6">
                                <div class="card">
                                    <div class="card-body" style="min-height: 222px;">
                                        <div class="theme-avtar bg-warning mb-3">
                                            <i class="ti ti-receipt-2"></i>
                                        </div>
                                        <h6 class="mb-3"><a href="{{route('invoices.index')}}" class="dashboard-link">{{ __('Total Invoice') }}</a></h6>
                                        <h3 class="mb-0">{{($invoice['total_invoice'] > 100 ? '99+' : $invoice['total_invoice'])}} <span class="{{$label2}} text-sm">{{$invoice_percentage}}%</span></h3>
                                    </div>
                                </div>
                            </div>
                        @endif
                        @if(Auth::user()->type =='company')
                            <div class="col-lg-3 col-6">
                                <div class="card">
                                    <div class="card-body" style="min-height: 222px;">
                                        <div class="theme-avtar bg-danger mb-3">
                                            <i class="ti ti-users"></i>
                                        </div>
                                        <h6 class="mb-3"><a href="{{route('users.index')}}" class="dashboard-link">{{ __('Total Staff') }}</a></h6>
                                        <h3 class="mb-0">{{($users['staff'] > 100) ? '99+' : $users['staff']}}</h3>
                                    </div>
                                </div>
                            </div>
                        @endif
                        @if(Auth::user()->type =='client')
                            <div class="col-lg-3 col-6">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="theme-avtar bg-info mb-3">
                                            <i class="ti ti-click"></i>
                                        </div>
                                        <h6 class="mb-3">{{__('Total Project Budget')}}</h6>
                                        <h3 class="mb-0">{{ Auth::user()->priceFormat($project['project_budget']) }}<span class="{{$label3}} text-sm">{{$client_project_budget_due_per}}%</span></h3>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                    @if(Auth::user()->type =='company' || Auth::user()->type =='client')
                        <div class="card">
                            <div class="card-header">
                                <h5>{{__('Top Due Payment')}}</h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table">
                                        <thead>
                                        <tr>
                                            <th>{{__('Invoice ID')}}</th>
                                            <th>{{__('Due Amount')}}</th>
                                            <th>{{__('Due Date')}}</th>
                                            <th>{{__('Action')}}</th>
                                        </tr>
                                        </thead>
                                        <tbody class="list">
                                            @forelse($top_due_invoice as $invoice)

                                                <tr>
                                                    <td class="Id">
                                                        <a href="{{route('invoices.show',$invoice->id)}}">{{ App\Models\Utility::invoiceNumberFormat($invoice->invoice_id) }}</a></td>
                                                    <td>{{Auth::user()->priceFormat($invoice->getDue()) }}</td>
                                                    <td>{{ Auth::user()->dateFormat($invoice->due_date) }}</td>
                                                    <td>
                                                        <a href="{{ route('invoices.show', $invoice->id) }}" class="btn btn-sm bg-warning btn-icon" data-bs-whatever="{{__('View')}}" data-bs-toggle="tooltip" title="{{ __('View') }}" data-bs-original-title="{{__('View')}}">
                                                            <span class="text-white">
                                                            <i class="ti ti-eye"></i></span>
                                                        </a>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr class="text-center">
                                                    <td colspan="4">{{__('No Data Found.!')}}</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    @endif

                    <div class="card">
                        <div class="card-header">
                            <h5>{{__('Top Due Project')}}</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                    <tr>
                                        <th>{{__('Task Name')}}</th>
                                        <th>{{__('Remain Task')}}</th>
                                        <th>{{__('Due Date')}}</th>
                                        <th>{{__('Action')}}</th>
                                    </tr>
                                    </thead>
                                    <tbody class="list">
                                        @forelse($project['projects'] as $project)
                                            @php
                                                $datetime1 = new DateTime($project->due_date);
                                                $datetime2 = new DateTime(date('Y-m-d'));
                                                $interval = $datetime1->diff($datetime2);
                                                $days = $interval->format('%a');

                                                $project_last_stage = ($project->project_last_stage($project->id))?$project->project_last_stage($project->id)->id:'';
                                                $total_task = $project->project_total_task($project->id);
                                                $completed_task=$project->project_complete_task($project->id,$project_last_stage);
                                                $remain_task=$total_task-$completed_task;
                                            @endphp
                                            <tr>
                                                <td class="id-web">
                                                    {{$project->name}}
                                                </td>
                                                <td>{{$remain_task }}</td>
                                                <td>{{ Auth::user()->dateFormat($project->due_date) }}</td>
                                                <td>
                                                    <a href="{{ route('projects.show', $project->id) }}" class="btn btn-sm bg-warning btn-icon" data-bs-whatever="{{__('View')}}" data-bs-toggle="tooltip" title="{{ __('View') }}" data-bs-original-title="{{__('View')}}">
                                                        <span class="text-white">
                                                        <i class="ti ti-eye"></i></span>
                                                    </a>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr class="text-center">
                                                <td colspan="4">{{__('No Data Found.!')}}</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-header">
                            <h5>{{__('Top Due Task')}}</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                    <tr>
                                        <th>{{__('Task Name')}}</th>
                                        <th>{{__('Assign To')}}</th>
                                        <th>{{__('Status')}}</th>
                                    </tr>
                                    </thead>
                                    <tbody class="list">
                                        @forelse($top_tasks as $top_task)
                                            <tr>
                                                <td class="id-web">
                                                    {{$top_task->title}}
                                                </td>
                                                <td>
                                                    @if(\Auth::user()->type != 'client' && \Auth::user()->type != 'company')
                                                        {{$top_task->project_name}}
                                                    @else
                                                        {{isset($top_task->task_user->name)}}
                                                    @endif
                                                </td>
                                                <td>
                                                    @if( $top_task->stage_name == 'In Progress')
                                                        <div class="badge bg-warning p-2 px-3">{{ $top_task->stage_name }}</div>
                                                    @elseif($top_task->stage_name == 'Bugs')
                                                        <div class="badge bg-danger p-2 px-3">{{ $top_task->stage_name }}</div>
                                                    @elseif($top_task->stage_name == 'To Do')
                                                        <div class="badge bg-info p-2 px-3">{{ $top_task->stage_name }}</div>
                                                    @endif
                                                </td>
                                            </tr>
                                        @empty
                                            <tr class="text-center">
                                                <td colspan="4">{{__('No Data Found.!')}}</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                @if(\Auth::user()->type != 'super admin')
                <div class="col-xxl-5">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between">
                            <h5 class="">{{__('Tasks Overview')}}</h5>
                            <h6 class="last-day-text">{{__('Last 7 Days')}}</h6>
                        </div>
                        <div class="card-body">
                            <canvas  id="chart-sales" height="200" class="p-3"></canvas>
                        </div>
                    </div>
                @endif
                @if(\Auth::user()->type != 'super admin')
                        <div class="card">
                            <div class="card-header">
                                <h5>{{__('Project Status')}}</h5>
                            </div>
                            <div class="card-body">
                                <div class="chart">
                                    <div class="chartjs-size-monitor">
                                        <div class="chartjs-size-monitor-expand">
                                            <div class=""></div>
                                        </div>
                                        <div class="chartjs-size-monitor-shrink">
                                            <div class=""></div>
                                        </div>
                                    </div>
                                     <div id="chart-doughnut" class="chart-canvas chartjs-render-monitor" height="150"></div>
                                </div>
                                <div class="project-details" >
                                    <div class="row">
                                        <div class="col text-center">
                                            <div class="tx-gray-500 small">{{__('On Going')}}</div>
                                            <div class="font-weight-bold">{{ number_format($projectData['on_going'],2) }} %</div>
                                        </div>
                                        <div class="col text-center">
                                            <div class="tx-gray-500 small">{{__('On Hold')}}</div>
                                            <div class="font-weight-bold">{{ number_format($projectData['on_hold'],2) }} %</div>
                                        </div>
                                        <div class="col text-center">
                                            <div class="tx-gray-500 small">{{__('Completed')}}</div>
                                            <div class="font-weight-bold">{{ number_format($projectData['completed'],2) }} %</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @if (\Auth::user()->type == 'company')
                            <div class="card">
                                <div class="card-header">
                                    <h5>{{ __('Storage Status') }} <small>({{ $authusers->storage_limit . 'MB' }} / {{ $plan->storage_limit . 'MB' }})</small> </h5>
                                </div>

                                <div class="card shadow-none mb-0">
                                    <div class="card-body rounded p-3">
                                        <div id="device-chart"></div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                @endif
            </div>
        </div>
        <!-- [ sample-page ] end -->
    </div>
@endsection
