@extends('layouts.app') @section('title', $pageTitle) @section('styles')
<link href="{{ asset('admin/css/historydata.css') }}" rel="stylesheet" type="text/css" />
<link href="{{ asset('admin/css/sidebar-slider.css') }}" rel="stylesheet" type="text/css" />
<style>
    .kv-label {
        font-weight: 600;
        color: #475569;
    }
    .kv-box {
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 18px;
    }
    .kv-row {
        margin-bottom: 10px;
    }
</style>
@stop @section('content')
<div class="loader--ripple" style="display: none;">
    <div></div>
    <div></div>
</div>
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Register Invoice View</h4>
                <div class="d-flex gap-2">
                    <a href="{{ route('budgets') }}" class="btn btn-secondary btn-sm">Back</a>
                </div>
            </div>

            <div class="card-body">
                <div class="live-preview" style="padding-left: 25px; padding-right: 25px;">
                    {{-- Invoice header --}}
                    <div class="row gy-4">
                        <div class="col-xxl-4 col-md-6">
                            <div class="kv-box">
                                <div class="kv-row">
                                    <span class="kv-label">Invoice Number:</span>
                                    <div>{{ $display['invoiceNumber'] }}</div>
                                </div>
                                <div class="kv-row">
                                    <span class="kv-label">Invoice Date:</span>
                                    <div>{{ $display['invoiceDate'] }}</div>
                                </div>
                                <div class="kv-row">
                                    <span class="kv-label">Created By:</span>
                                    <div>{{ $display['created_by'] }}</div>
                                </div>
                                <div class="kv-row">
                                    <span class="kv-label">Created At:</span>
                                    <div>{{ $display['created_at'] }}</div>
                                </div>
                            </div>
                        </div>

                        <div class="col-xxl-4 col-md-6">
                            <div class="kv-box">
                                <div class="kv-row">
                                    <span class="kv-label">Paid Period:</span>
                                    <div>{{ $display['paidPeriod'] }} ({{ $display['periodPaid'] }})</div>
                                </div>
                                <div class="kv-row">
                                    <span class="kv-label">Criterion:</span>
                                    <div>{{ $display['criterion'] }}</div>
                                </div>
                            </div>
                        </div>

                        <div class="col-xxl-4 col-md-12">
                            <div class="kv-box">
                                <div class="kv-row">
                                    <span class="kv-label">Sub Total:</span>
                                    <div>{{ $display['subTotal'] }}</div>
                                </div>
                                <div class="kv-row">
                                    <span class="kv-label">VAT Rate:</span>
                                    <div>{{ $display['vat_rate'] }}</div>
                                </div>
                                <div class="kv-row">
                                    <span class="kv-label">VAT Amount:</span>
                                    <div>{{ $display['vat_amount'] }}</div>
                                </div>
                                <div class="kv-row">
                                    <span class="kv-label">Total:</span>
                                    <div>{{ $display['total'] }}</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Client / License --}}
                    <div class="row gy-4 mt-2">
                        <div class="col-xxl-6 col-md-6">
                            <div class="kv-box">
                                <div class="kv-row">
                                    <span class="kv-label">Commercial Name:</span>
                                    <div>{{ $display['commercialName'] }}</div>
                                </div>
                                <div class="kv-row">
                                    <span class="kv-label">Company:</span>
                                    <div>{{ $display['company'] }}</div>
                                </div>
                                <div class="kv-row">
                                    <span class="kv-label">User Type:</span>
                                    <div>{{ $display['userType'] }}</div>
                                </div>
                                <div class="kv-row">
                                    <span class="kv-label">Licensed Concept:</span>
                                    <div>{{ $display['licensedConcept'] }}</div>
                                </div>
                                <div class="kv-row">
                                    <span class="kv-label">Licensed Environment:</span>
                                    <div>{{ $display['licensedEnvironment'] }}</div>
                                </div>
                                <div class="kv-row">
                                    <span class="kv-label">Category:</span>
                                    <div>{{ $display['category'] }}</div>
                                </div>
                                <div class="kv-row">
                                    <span class="kv-label">Subcategory:</span>
                                    <div>{{ $display['subcategory'] }}</div>
                                </div>
                                <?php /* 
                                    @if($display['license_pdf_url'])
                                    <div class="kv-row">
                                        <span class="kv-label">License PDF:</span>
                                        <div><a class="link-primary" target="_blank" href="{{ $display['license_pdf_url'] }}">View PDF</a></div>
                                    </div>
                                    @endif
                                */ ?>
                            </div>
                        </div>

                        <div class="col-xxl-6 col-md-6">
                            <div class="kv-box">
                                <div class="kv-row">
                                    <span class="kv-label">Begin:</span>
                                    <div>{{ $display['begin_period'] }}</div>
                                </div>
                                <div class="kv-row">
                                    <span class="kv-label">Finish:</span>
                                    <div>{{ $display['finish_period'] }}</div>
                                </div>
                                <div class="kv-row">
                                    <span class="kv-label">Frequency:</span>
                                    <div>{{ $display['frequency'] }}</div>
                                </div>
                                <div class="kv-row">
                                    <span class="kv-label">Total Months:</span>
                                    <div>{{ $display['total_months'] }}</div>
                                </div>
                                <div class="kv-row">
                                    <span class="kv-label">Status:</span>
                                    <div>{{ $display['status'] }}</div>
                                </div>
                                <div class="kv-row">
                                    <span class="kv-label">Condition:</span>
                                    <div>{{ $display['condition'] }}</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Concept --}}
                    <div class="row gy-4 mt-2">
                        <div class="col-12">
                            <div class="kv-box">
                                <span class="kv-label">Concept:</span>
                                <div class="mt-2">{{ $display['concept'] }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection @section('script') @stop
