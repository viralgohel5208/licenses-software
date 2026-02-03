<!-- Modal Content for Viewing/Validating -->
<!-- File: resources/views/budget/validations/modal-content.blade.php -->
@php
    // Helper function to safely format dates
    function formatDate($date, $format = 'M d, Y') {
        if (!$date) return '';
        try {
            return is_string($date) ? 
                \Carbon\Carbon::parse($date)->format($format) : 
                $date->format($format);
        } catch (\Exception $e) {
            return $date; // Return as-is if can't parse
        }
    }
    
    function formatDateTime($date, $format = 'M d, Y H:i') {
        return formatDate($date, $format);
    }
@endphp

<div class="validation-detail-container">
    <!-- Header Information -->
    <div class="row mb-4">
        <div class="col-md-6">
            <h5 class="mb-3">Report Information</h5>
            <table class="table table-sm table-borderless">
                <tr>
                    <td class="text-muted" width="140">Report Type:</td>
                    <td>
                        <span class="badge bg-{{ $validation->report_type === 'billing' ? 'primary' : 'success' }}">
                            {{ ucfirst($validation->report_type) }}
                        </span>
                    </td>
                </tr>
                <tr>
                    <td class="text-muted">Period:</td>
                    <td>
                        <strong>{{ formatDate($validation->period_start) }} - {{ formatDate($validation->period_end) }}</strong>
                    </td>
                </tr>
                @if($validation->title)
                <tr>
                    <td class="text-muted">Title:</td>
                    <td>{{ $validation->title }}</td>
                </tr>
                @endif
                <tr>
                    <td class="text-muted">Created By:</td>
                    <td>{{ $validation->creator->name ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <td class="text-muted">Created Date:</td>
                    <td>{{ formatDateTime($validation->created_at) }}</td>
                </tr>
            </table>
        </div>
        <div class="col-md-6">
            <h5 class="mb-3">Validation Status</h5>
            <table class="table table-sm table-borderless">
                <tr>
                    <td class="text-muted" width="140">Overall Status:</td>
                    <td>
                        @php
                            $statusColors = [
                                'Pending Accountant Validation' => 'warning',
                                'Pending Management Validation' => 'info',
                                'Approved' => 'success',
                                'Rejected by Accountant' => 'danger',
                                'Rejected by Management' => 'danger'
                            ];
                            $color = $statusColors[$validation->status] ?? 'secondary';
                        @endphp
                        <span class="badge bg-{{ $color }}">{{ $validation->status }}</span>
                    </td>
                </tr>
                <tr>
                    <td class="text-muted">Accountant:</td>
                    <td>
                        @if($validation->accountant)
                            <div>{{ $validation->accountant->name ?? 'N/A' }}</div>
                            @if($validation->accountant_validated_at)
                                <small class="text-muted">{{ formatDateTime($validation->accountant_validated_at) }}</small>
                            @endif
                            <span class="badge bg-{{ $validation->accountant_status === 'approved' ? 'success' : ($validation->accountant_status === 'rejected' ? 'danger' : 'warning') }} ms-2">
                                {{ ucfirst($validation->accountant_status) }}
                            </span>
                        @else
                            <span class="text-muted">Pending</span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <td class="text-muted">Management:</td>
                    <td>
                        @if($validation->management)
                            <div>{{ $validation->management->name ?? 'N/A' }}</div>
                            @if($validation->management_validated_at)
                                <small class="text-muted">{{ formatDateTime($validation->management_validated_at) }}</small>
                            @endif
                            <span class="badge bg-{{ $validation->management_status === 'approved' ? 'success' : ($validation->management_status === 'rejected' ? 'danger' : 'warning') }} ms-2">
                                {{ ucfirst($validation->management_status) }}
                            </span>
                        @else
                            <span class="text-muted">Pending</span>
                        @endif
                    </td>
                </tr>
            </table>
        </div>
    </div>

    <!-- Summary by Concept -->
    <div class="card mb-4">
        <div class="card-header bg-light">
            <h5 class="mb-0">Summary by Concept</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Concept</th>
                            <th class="text-end">Count</th>
                            @if($validation->report_type === 'billing')
                            <th class="text-end">Subtotal</th>
                            <th class="text-end">VAT</th>
                            @endif
                            <th class="text-end">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if(isset($validation->concepts_data['sections']))
                            @foreach($validation->concepts_data['sections'] as $section)
                                @if(isset($section['concepts']))
                                    @foreach($section['concepts'] as $concept)
                                    <tr>
                                        <td><strong>{{ $concept['name'] ?? 'N/A' }}</strong></td>
                                        <td class="text-end">{{ $concept['count'] ?? 0 }}</td>
                                        @if($validation->report_type === 'billing')
                                        <td class="text-end">{{ number_format($concept['subTotal'] ?? 0, 2) }}</td>
                                        <td class="text-end">{{ number_format($concept['vat'] ?? 0, 2) }}</td>
                                        @endif
                                        <td class="text-end"><strong>{{ number_format($concept['total'] ?? 0, 2) }}</strong></td>
                                    </tr>
                                    @endforeach
                                @endif
                            @endforeach
                        @endif
                    </tbody>
                    @if(isset($validation->concepts_data['grandTotal']))
                    <tfoot class="table-dark">
                        <tr>
                            <th>Grand Total</th>
                            <th class="text-end">{{ $validation->concepts_data['grandTotal']['count'] ?? 0 }}</th>
                            @if($validation->report_type === 'billing')
                            <th class="text-end">{{ number_format($validation->concepts_data['grandTotal']['subTotal'] ?? 0, 2) }}</th>
                            <th class="text-end">{{ number_format($validation->concepts_data['grandTotal']['vat'] ?? 0, 2) }}</th>
                            @endif
                            <th class="text-end"><strong>{{ number_format($validation->concepts_data['grandTotal']['total'] ?? 0, 2) }}</strong></th>
                        </tr>
                    </tfoot>
                    @endif
                </table>
            </div>
        </div>
    </div>

    <!-- Validation Form -->
    @if($canValidate)
    <form id="validationDetailForm">
        @csrf
        <input type="hidden" name="validation_id" value="{{ $validation->id }}">
    @endif

        <!-- Detailed Items by Concept -->
        <div class="card mb-4">
            <div class="card-header bg-light">
                <h5 class="mb-0">Detailed Items for Validation</h5>
            </div>
            <div class="card-body">
                @foreach($itemsByConcept as $concept => $items)
                <div class="concept-group mb-4">
                    <h6 class="border-bottom pb-2 mb-3">
                        <i class="ri-folder-line me-2"></i>{{ $concept ?: 'Uncategorized' }}
                        <span class="badge bg-secondary ms-2">{{ $items->count() }} items</span>
                    </h6>
                    
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered">
                            <thead class="table-light">
                                <tr>
                                    <th width="60">ID</th>
                                    <th>Description</th>
                                    <th class="text-end" width="120">Original Amount</th>
                                    @if($canValidate && $userRole === 'accountant')
                                    <th class="text-end" width="140">Validated Amount</th>
                                    @elseif($validation->accountant_status === 'approved')
                                    <th class="text-end" width="120">Validated Amount</th>
                                    @endif
                                    <th width="100">Accountant</th>
                                    <th width="100">Management</th>
                                    @if($canValidate)
                                    <th width="120">Action</th>
                                    @endif
                                    <th width="250">Notes</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($items as $item)
                                @php
                                    $invoice = $item->invoice ?? null;
                                    $income = $item->income ?? null;
                                @endphp
                                <tr id="item-row-{{ $item->id }}">
                                    <td>{{ $item->item_id }}</td>
                                    <td>
                                        @if($item->item_type === 'invoice' && $invoice)
                                            Invoice #{{ $invoice->invoiceNumber ?? 'N/A' }}<br>
                                            <small class="text-muted">{{ $invoice->clientName ?? '' }}</small>
                                        @elseif($item->item_type === 'income' && $income)
                                            {{ $income->description ?? 'N/A' }}<br>
                                            @if(isset($income->income_date))
                                                <small class="text-muted">{{ formatDate($income->income_date) }}</small>
                                            @endif
                                        @else
                                            N/A
                                        @endif
                                    </td>
                                    <td class="text-end">{{ number_format($item->original_amount ?? 0, 2) }}</td>
                                    
                                    @if($canValidate && $userRole === 'accountant')
                                    <td>
                                        <input type="number" 
                                               step="0.01" 
                                               class="form-control form-control-sm text-end" 
                                               name="items[{{ $item->id }}][validated_amount]" 
                                               value="{{ $item->validated_amount ?? $item->original_amount }}"
                                               id="amount-{{ $item->id }}">
                                    </td>
                                    @elseif($validation->accountant_status === 'approved')
                                    <td class="text-end">
                                        {{ number_format($item->validated_amount ?? $item->original_amount ?? 0, 2) }}
                                    </td>
                                    @endif
                                    
                                    <td class="text-center">
                                        @php
                                            $accStatus = $item->accountant_status ?? 'pending';
                                            $accColor = $accStatus === 'approved' ? 'success' : ($accStatus === 'rejected' ? 'danger' : 'warning');
                                        @endphp
                                        <span class="badge bg-{{ $accColor }}">{{ ucfirst($accStatus) }}</span>
                                    </td>
                                    <td class="text-center">
                                        @php
                                            $mgtStatus = $item->management_status ?? 'pending';
                                            $mgtColor = $mgtStatus === 'approved' ? 'success' : ($mgtStatus === 'rejected' ? 'danger' : 'warning');
                                        @endphp
                                        <span class="badge bg-{{ $mgtColor }}">{{ ucfirst($mgtStatus) }}</span>
                                    </td>
                                    
                                    @if($canValidate)
                                    <td>
                                        @php
                                            $currentStatus = $item->{$userRole.'_status'} ?? 'pending';
                                        @endphp
                                        <select class="form-select form-select-sm" 
                                                name="items[{{ $item->id }}][status]" 
                                                id="status-{{ $item->id }}"
                                                onchange="toggleNotes({{ $item->id }})">
                                            <option value="pending" {{ $currentStatus === 'pending' ? 'selected' : '' }}>Pending</option>
                                            <option value="approved" {{ $currentStatus === 'approved' ? 'selected' : '' }}>Approve</option>
                                            <option value="rejected" {{ $currentStatus === 'rejected' ? 'selected' : '' }}>Reject</option>
                                        </select>
                                    </td>
                                    @endif
                                    
                                    <td>
                                        @if($canValidate)
                                        @php
                                            $currentNotes = $item->{$userRole.'_notes'} ?? '';
                                        @endphp
                                        <textarea class="form-control form-control-sm" 
                                                  name="items[{{ $item->id }}][notes]" 
                                                  id="notes-{{ $item->id }}"
                                                  rows="2" 
                                                  placeholder="Add notes..."
                                                  {{ $currentStatus !== 'rejected' ? 'style=display:none' : '' }}>{{ $currentNotes }}</textarea>
                                        @else
                                        <div>
                                            @if($item->accountant_notes)
                                            <small><strong>Accountant:</strong> {{ $item->accountant_notes }}</small><br>
                                            @endif
                                            @if($item->management_notes)
                                            <small><strong>Management:</strong> {{ $item->management_notes }}</small>
                                            @endif
                                            @if(!$item->accountant_notes && !$item->management_notes)
                                            <span class="text-muted">No notes</span>
                                            @endif
                                        </div>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Validation Notes -->
        @if($canValidate)
        <div class="card mb-4">
            <div class="card-header bg-light">
                <h5 class="mb-0">Overall Notes</h5>
            </div>
            <div class="card-body">
                <textarea class="form-control" 
                          name="notes" 
                          rows="3" 
                          placeholder="Add your overall notes here (required for rejection)..."></textarea>
            </div>
        </div>
        @else
        <!-- Display existing notes -->
        @if($validation->accountant_notes || $validation->management_notes)
        <div class="card mb-4">
            <div class="card-header bg-light">
                <h5 class="mb-0">Validation Notes</h5>
            </div>
            <div class="card-body">
                @if($validation->accountant_notes)
                <div class="mb-3">
                    <strong>Accountant Notes:</strong>
                    <p class="mb-0">{{ $validation->accountant_notes }}</p>
                </div>
                @endif
                @if($validation->management_notes)
                <div>
                    <strong>Management Notes:</strong>
                    <p class="mb-0">{{ $validation->management_notes }}</p>
                </div>
                @endif
            </div>
        </div>
        @endif
        @endif

    @if($canValidate)
    </form>
    @endif

    <!-- Action Buttons -->
    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        
        @if($canValidate)
        <button type="button" class="btn btn-danger" onclick="submitValidation('reject', {{ $validation->id }})">
            <i class="ri-close-circle-line me-1"></i> Reject
        </button>
        <button type="button" class="btn btn-success" onclick="submitValidation('approve', {{ $validation->id }})">
            <i class="ri-check-circle-line me-1"></i> Approve
        </button>
        @endif
        
        @if(auth()->user()->hasRole('admin') && 
            ($validation->accountant_status === 'rejected' || $validation->management_status === 'rejected'))
        <button type="button" class="btn btn-warning" onclick="showResendModal({{ $validation->id }})">
            <i class="ri-restart-line me-1"></i> Resend for Review
        </button>
        @endif
    </div>
</div>

<script>
function toggleNotes(itemId) {
    const status = document.getElementById('status-' + itemId).value;
    const notesField = document.getElementById('notes-' + itemId);
    
    if (status === 'rejected') {
        notesField.style.display = 'block';
        notesField.required = true;
    } else {
        notesField.style.display = 'none';
        notesField.required = false;
    }
}
</script>