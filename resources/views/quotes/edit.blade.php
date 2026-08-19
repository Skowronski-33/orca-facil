@extends('layouts.app')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('quotes.index') }}">Orçamentos</a></li>
    <li class="breadcrumb-item active" aria-current="page">Editar Orçamento</li>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-md-11">
        <div class="enterprise-card">
            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3" style="border-color: var(--border-light) !important;">
                <h5 class="m-0 text-title"><i class="fa-solid fa-file-pen me-2 text-muted"></i>Editar Orçamento: {{ $quote->quote_number }}</h5>
                <a href="{{ route('quotes.index') }}" class="btn btn-secondary btn-sm">
                    <i class="fa-solid fa-arrow-left me-1"></i> Voltar
                </a>
            </div>

            <form action="{{ route('quotes.update', $quote) }}" method="POST" id="quoteForm">
                @csrf
                @method('PUT')

                <!-- Basic Fields Card -->
                <div class="mb-4">
                    <div class="fw-bold text-title border-bottom pb-2 mb-3" style="font-size: 0.95rem; border-color: var(--border-light) !important;">
                        Dados Gerais
                    </div>

                    <div class="row g-3">
                        <div class="col-md-4">
                            <label for="client_id" class="form-label">Cliente</label>
                            <select class="form-select @error('client_id') is-invalid @enderror" id="client_id" name="client_id" required>
                                @foreach($clients as $client)
                                    <option value="{{ $client->id }}" {{ old('client_id', $quote->client_id) == $client->id ? 'selected' : '' }}>
                                        {{ $client->name }} ({{ $client->document }})
                                    </option>
                                @endforeach
                            </select>
                            @error('client_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="validity_date" class="form-label">Data de Validade</label>
                            <input type="date" class="form-control @error('validity_date') is-invalid @enderror" id="validity_date" name="validity_date" value="{{ old('validity_date', $quote->validity_date->format('Y-m-d')) }}" required>
                            @error('validity_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                                <option value="rascunho" {{ old('status', $quote->status) === 'rascunho' ? 'selected' : '' }}>Rascunho</option>
                                <option value="pendente" {{ old('status', $quote->status) === 'pendente' ? 'selected' : '' }}>Pendente</option>
                                
                                @if(auth()->user()->isAdmin() || auth()->user()->isGerente())
                                    <option value="aprovado" {{ old('status', $quote->status) === 'aprovado' ? 'selected' : '' }}>Aprovado (Faturado)</option>
                                    <option value="cancelado" {{ old('status', $quote->status) === 'cancelado' ? 'selected' : '' }}>Cancelado</option>
                                @endif
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Products Selector / Line Items -->
                <div class="mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2" style="border-color: var(--border-light) !important;">
                        <span class="fw-bold text-title" style="font-size: 0.95rem;">Produtos / Serviços</span>
                        <button type="button" class="btn btn-sm btn-secondary" id="addItemBtn">
                            <i class="fa-solid fa-plus me-1"></i> Adicionar Item
                        </button>
                    </div>

                    @error('items')
                        <div class="alert alert-danger py-2 small">{{ $message }}</div>
                    @enderror

                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th style="width: 50%;">Item</th>
                                    <th style="width: 12%;" class="text-center">Medida</th>
                                    <th style="width: 16%;" class="text-end">Preço Unitário</th>
                                    <th style="width: 12%;" class="text-center">Quantidade</th>
                                    <th style="width: 10%;" class="text-end">Remover</th>
                                </tr>
                            </thead>
                            <tbody id="itemsContainer">
                                <!-- JS appends rows here -->
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Adjustments and Totals -->
                <div class="row g-4 justify-content-between">
                    <!-- Observations -->
                    <div class="col-md-7">
                        <label for="observations" class="form-label">Observações da Proposta</label>
                        <textarea class="form-control" id="observations" name="observations" rows="5" placeholder="Condições de pagamento, prazos de entrega, observações adicionais..."></textarea>
                    </div>

                    <!-- Totals Box -->
                    <div class="col-md-5">
                        <div class="border rounded p-3" style="background-color: #f8fafc; border-color: var(--border-light) !important;">
                            <div class="row g-2 mb-2 align-items-center">
                                <div class="col-6 text-muted small fw-semibold">Desconto (R$):</div>
                                <div class="col-6">
                                    <input type="number" step="0.01" class="form-control form-control-sm text-end" id="discount" name="discount" value="{{ old('discount', $quote->discount) }}">
                                </div>
                            </div>
                            
                            <div class="row g-2 mb-3 align-items-center">
                                <div class="col-6 text-muted small fw-semibold">Imposto / Taxa (%):</div>
                                <div class="col-6">
                                    <input type="number" step="0.01" class="form-control form-control-sm text-end" id="tax" name="tax" value="{{ old('tax', $quote->tax) }}">
                                </div>
                            </div>

                            <hr style="border-color: var(--border-light);">

                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="text-muted small">Subtotal:</span>
                                <span class="fw-semibold text-title" id="subtotalVal">R$ 0,00</span>
                            </div>
                            
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="text-muted small text-danger">Desconto:</span>
                                <span class="fw-semibold text-danger" id="discountVal">R$ 0,00</span>
                            </div>
                            
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="text-muted small">Taxas/Impostos:</span>
                                <span class="fw-semibold text-title" id="taxVal">R$ 0,00</span>
                            </div>

                            <div class="d-flex justify-content-between align-items-center pt-2 border-top" style="border-color: var(--border-color) !important;">
                                <span class="fw-bold fs-5 text-title">Valor Total:</span>
                                <span class="fw-bold fs-5 text-success" id="totalVal">R$ 0,00</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Submit buttons -->
                <div class="d-flex justify-content-end gap-2 border-top mt-4 pt-3" style="border-color: var(--border-light) !important;">
                    <a href="{{ route('quotes.index') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary px-4">Salvar Alterações</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const products = {!! json_encode($products) !!};
    let itemIndex = 0;

    function formatCurrency(value) {
        return new Intl.NumberFormat('pt-BR', { style: 'currency', currency: 'BRL' }).format(value);
    }

    function addRow(productId = '', quantity = 1) {
        const tr = document.createElement('tr');
        tr.id = `item-row-${itemIndex}`;
        
        let optionsHtml = '<option value="" disabled selected>Selecione um produto...</option>';
        products.forEach(p => {
            optionsHtml += `<option value="${p.id}" ${productId == p.id ? 'selected' : ''}>${p.name}</option>`;
        });

        tr.innerHTML = `
            <td>
                <select class="form-select item-product" name="items[${itemIndex}][product_id]" required>
                    ${optionsHtml}
                </select>
            </td>
            <td class="text-center">
                <span class="badge bg-secondary item-unit-badge">-</span>
            </td>
            <td class="text-end">
                <span class="item-price-label fw-semibold text-title">R$ 0,00</span>
            </td>
            <td>
                <input type="number" class="form-control item-qty text-center mx-auto" name="items[${itemIndex}][quantity]" value="${quantity}" min="1" style="max-width: 90px;" required>
            </td>
            <td class="text-end">
                <button type="button" class="btn btn-sm btn-outline-danger remove-item-btn">
                    <i class="fa-solid fa-trash-can"></i>
                </button>
            </td>
        `;

        document.getElementById('itemsContainer').appendChild(tr);

        const select = tr.querySelector('.item-product');
        const qtyInput = tr.querySelector('.item-qty');
        const removeBtn = tr.querySelector('.remove-item-btn');

        select.addEventListener('change', () => {
            updateRowInfo(tr);
            calculateTotals();
        });

        qtyInput.addEventListener('input', calculateTotals);

        removeBtn.addEventListener('click', () => {
            tr.remove();
            calculateTotals();
        });

        itemIndex++;
        
        if(productId) {
            updateRowInfo(tr);
        }
    }

    function updateRowInfo(row) {
        const select = row.querySelector('.item-product');
        const unitBadge = row.querySelector('.item-unit-badge');
        const priceLabel = row.querySelector('.item-price-label');

        const selectedId = select.value;
        const product = products.find(p => p.id == selectedId);

        if (product) {
            unitBadge.textContent = product.unit;
            priceLabel.textContent = formatCurrency(parseFloat(product.price));
            priceLabel.dataset.price = product.price;
        } else {
            unitBadge.textContent = '-';
            priceLabel.textContent = 'R$ 0,00';
            priceLabel.dataset.price = 0;
        }
    }

    function calculateTotals() {
        let subtotal = 0;
        const rows = document.querySelectorAll('#itemsContainer tr');

        rows.forEach(row => {
            const select = row.querySelector('.item-product');
            const qtyInput = row.querySelector('.item-qty');
            const priceLabel = row.querySelector('.item-price-label');

            if (select.value && qtyInput.value) {
                const price = parseFloat(priceLabel.dataset.price || 0);
                const qty = parseInt(qtyInput.value || 0);
                subtotal += (price * qty);
            }
        });

        const discount = parseFloat(document.getElementById('discount').value || 0);
        const taxPercent = parseFloat(document.getElementById('tax').value || 0);

        const subtotalWithDiscount = Math.max(0, subtotal - discount);
        const taxAmount = subtotalWithDiscount * (taxPercent / 100);
        const total = subtotalWithDiscount + taxAmount;

        document.getElementById('subtotalVal').textContent = formatCurrency(subtotal);
        document.getElementById('discountVal').textContent = formatCurrency(discount);
        document.getElementById('taxVal').textContent = formatCurrency(taxAmount);
        document.getElementById('totalVal').textContent = formatCurrency(total);
    }

    document.getElementById('addItemBtn').addEventListener('click', () => addRow());
    document.getElementById('discount').addEventListener('input', calculateTotals);
    document.getElementById('tax').addEventListener('input', calculateTotals);

    @if(old('items'))
        @foreach(old('items') as $idx => $oldItem)
            addRow("{{ $oldItem['product_id'] }}", "{{ $oldItem['quantity'] }}");
        @endforeach
    @else
        @foreach($quote->items as $item)
            addRow("{{ $item->product_id }}", "{{ $item->quantity }}");
        @endforeach
    @endif
    
    calculateTotals();
</script>
@endsection
