@extends('layouts.app')
@section('title', $pageTitle)
@section('styles')
@stop

@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Create Billing</h4>
            </div>
            <div class="card-body">
                <div class="live-preview">
                    <form id="licensesAgreementsDetails" method="POST" action="{{ route('billing-list.store') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="row gy-4 mb-2">
                            <div class="col-xxl-6 col-md-6">
                                <label for="commercialName" class="form-label">Commercial Name</label>
                                <select class="form-control" id="commercialName" name="commercialName" data-choices data-choices-sorting-false placeholder="Select Commercial Name...">
                                    <option value="">Select Commercial Name...</option>
                                    @foreach($clients as $client)
                                        <option value="{{ $client->id }}" >
                                            {{ $client->commercialName }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('commercialName') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>

                            <div class="col-xxl-6 col-md-6">
                                <label for="user_type" class="form-label">User Type</label>
                                <input type="text" class="form-control" name="user_type" id="user_type" placeholder="Enter user type" readonly>
                                @error('user_type') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="row gy-4 mb-2">
                            <div class="col-xxl-6 col-md-6">
                                <label for="company" class="form-label">Company</label>
                                <input type="text" class="form-control" name="company" id="company" placeholder="Enter company" readonly>
                                @error('company') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>

                            <div class="col-xxl-6 col-md-6">
                                <label for="concept" class="form-label">Concept</label>
                                <input type="text" class="form-control" name="concept" id="concept" placeholder="Enter concept" readonly>
                                @error('concept') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="row gy-4 mb-2">
                            <div class="col-xxl-6 col-md-6">
                                <label for="licensedConcept" class="form-label">Licensed Concept</label>
                                <input type="text" class="form-control" name="licensedConcept" id="licensedConcept" placeholder="Enter licensed concept" readonly>
                                @error('licensedConcept') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>

                            <div class="col-xxl-6 col-md-6">
                                <label for="licensedEnvironment" class="form-label">Licensed Environment</label>
                                <input type="text" class="form-control" name="licensedEnvironment" id="licensedEnvironment" placeholder="Enter licensed environment" readonly>
                                @error('licensedEnvironment') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="row gy-4 mb-2">
                            <div class="col-xxl-12 col-md-12">
                                <label for="invoiceNumber" class="form-label">Invoice No</label>
                                <select class="form-control" id="invoiceNumber" name="invoiceNumber">
                                    <option value="">Select Invoice No...</option>
                                </select>
                                @error('invoiceNumber') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="row gy-4 mb-2">
                            <div class="col-xxl-6 col-md-6">
                                <label for="invoiceDate" class="form-label">Invoice Date</label>
                                <input type="text" class="form-control" name="invoiceDate" id="invoiceDate" placeholder="Enter invoice date" readonly>
                                @error('invoiceDate') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>

                            <div class="col-xxl-6 col-md-6">
                                <label for="criterion" class="form-label">Criterion</label>
                                <input type="text" class="form-control" name="criterion" id="criterion" placeholder="Enter criterion" readonly>
                                @error('criterion') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="row gy-4 mb-2">
                            <div class="col-xxl-6 col-md-6">
                                <label for="period" class="form-label">Period</label>
                                <input type="text" class="form-control" name="period" id="period" placeholder="Enter period" readonly>
                                @error('period') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>

                            <div class="col-xxl-6 col-md-6">
                                <label for="periodDetails" class="form-label">Period Details</label>
                                <input type="text" class="form-control" name="periodDetails" id="periodDetails" readonly>
                                @error('periodDetails') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="row gy-4 mb-2">
                            <div class="col-xxl-6 col-md-6">
                                <label for="subTotal" class="form-label">Sub Total</label>
                                <input type="text" class="form-control" name="subTotal" id="subTotal" placeholder="Enter sub total" readonly>
                                @error('subTotal') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>

                            <div class="col-xxl-6 col-md-6">
                                <label for="vat" class="form-label">Vat</label>
                                <input type="text" class="form-control" name="vat" id="vat" placeholder="Enter vat" readonly>
                                @error('vat') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="row gy-4 mb-2">
                            <div class="col-xxl-6 col-md-6">
                                <label for="total" class="form-label">Total</label>
                                <input type="text" class="form-control" name="total" id="total" placeholder="Enter sub total" readonly>
                                @error('total') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>

                            <div class="col-xxl-6 col-md-6">
                                <label for="balance" class="form-label">Balance</label>
                                <input type="text" class="form-control" name="balance" id="balance" placeholder="Enter balance">
                                @error('balance') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="row gy-4 mb-2">
                            <div class="col-xxl-6 col-md-6">
                                <label for="supportingDocument" class="form-label">Supporting Document</label>
                                <select class="form-control" id="supportingDocument" name="supportingDocument" data-choices data-choices-sorting-false placeholder="Select Supporting Document...">
                                    <option value="">Select Supporting Document...</option>
                                    <option value="1" >Cash Receipt number</option>
                                    <option value="2" >Credit Note No</option>
                                </select>
                                @error('supportingDocument') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>

                            <div class="col-xxl-6 col-md-6">
                                <label for="documentDetail" class="form-label">Document No</label>
                                <input type="text" class="form-control" name="documentDetail" id="documentDetail" placeholder="Enter document detail">
                                @error('documentDetail') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        
                        <div class="row mt-4">
                            <div class="text-end">
                                <button type="submit" class="btn btn-primary">Save Billing</button>
                                <a href="{{ route('billing-list') }}" class="btn btn-dark">Back</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const commercialSelect = document.getElementById('commercialName');
    const invoiceSelect = document.getElementById('invoiceNumber');
    const userTypeInput = document.getElementById('user_type');
    const licensedConceptInput = document.getElementById('licensedConcept');
    const licensedEnvironmentInput = document.getElementById('licensedEnvironment');
    const companyInput = document.getElementById('company');
    const conceptInput = document.getElementById('concept');
    commercialSelect.addEventListener('change', function() {
        const clientId = this.value;
        if (clientId) {
            fetch(`/billing-list/get-user-type/${clientId}`)
                .then(response => response.json())
                .then(data => {
                    userTypeInput.value = data.userType || '';
                    licensedConceptInput.value = data.licensedConcept || '';
                    licensedEnvironmentInput.value = data.licensedEnvironment || '';
                    companyInput.value = data.company || '';
                    conceptInput.value = data.concept || '';

                    if (data.invoices && Object.keys(data.invoices).length > 0) {
                        Object.entries(data.invoices).forEach(([id, number]) => {
                            const option = document.createElement('option');
                            option.value = id;
                            option.textContent = number;
                            invoiceSelect.appendChild(option);
                        });
                    }
                })
                .catch(error => console.error('Error:', error));
        } else {
            userTypeInput.value = '';
            licensedConceptInput.value = '';
            licensedEnvironmentInput.value = '';
            companyInput.value = '';
            conceptInput.value = '';
        }
    });
});
</script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const invoiceSelect = document.getElementById('invoiceNumber');
    const invoiceDateInput = document.getElementById('invoiceDate');
    const invoiceCriterionInput = document.getElementById('criterion');
    const invoicePeriodInput = document.getElementById('period');
    const invoicePeriodDetailsInput = document.getElementById('periodDetails');
    const invoiceSubTotalInput = document.getElementById('subTotal');
    const invoiceVatInput = document.getElementById('vat');
    const invoiceTotalInput = document.getElementById('total');

    invoiceSelect.addEventListener('change', function() {
        const invoiceId = this.value;
        if (invoiceId) {
            fetch(`/billing-list/get-invoices/${invoiceId}`)
                .then(response => response.json())
                .then(data => {
                    invoiceDateInput.value = data.invoiceDate || '';
                    invoiceCriterionInput.value = data.criterion || '';
                    invoicePeriodInput.value = data.period || '';
                    invoicePeriodDetailsInput.value = data.periodDetails || '';
                    invoiceSubTotalInput.value = data.subTotal || '';
                    invoiceVatInput.value = data.vat || '';
                    invoiceTotalInput.value = data.total || '';
                })
                .catch(error => console.error('Error:', error));
        } else {
            userTypeInput.value = '';
        }
    });
});
</script>
@stop