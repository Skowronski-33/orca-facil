<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Nota Fiscal {{ $invoice->invoice_number }}</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            color: #333;
            font-size: 12px;
            line-height: 1.5;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 100%;
            margin: 0 auto;
        }
        .header {
            border-bottom: 2px solid #333;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        .company-info {
            float: left;
            width: 50%;
        }
        .document-title {
            float: right;
            width: 50%;
            text-align: right;
        }
        .document-title h2 {
            margin: 0;
            font-size: 20px;
            color: #2f855a;
            text-transform: uppercase;
        }
        .document-title .doc-number {
            font-size: 16px;
            font-weight: bold;
            color: #4a5568;
            margin-top: 5px;
        }
        .clear {
            clear: both;
        }
        .section {
            margin-bottom: 20px;
        }
        .section-title {
            font-size: 13px;
            font-weight: bold;
            background-color: #f7fafc;
            border: 1px solid #e2e8f0;
            padding: 6px 10px;
            margin-bottom: 10px;
            text-transform: uppercase;
        }
        .details-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        .details-table td {
            padding: 4px 8px;
            vertical-align: top;
        }
        .details-table .label {
            font-weight: bold;
            color: #4a5568;
            width: 25%;
        }
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .items-table th, .items-table td {
            border: 1px solid #cbd5e0;
            padding: 8px;
            text-align: left;
        }
        .items-table th {
            background-color: #edf2f7;
            font-weight: bold;
        }
        .items-table .text-right {
            text-align: right;
        }
        .items-table .text-center {
            text-align: center;
        }
        .totals {
            float: right;
            width: 40%;
            margin-top: 10px;
        }
        .totals-table {
            width: 100%;
            border-collapse: collapse;
        }
        .totals-table td {
            padding: 5px 8px;
        }
        .totals-table .label {
            text-align: right;
            font-weight: bold;
            color: #4a5568;
        }
        .totals-table .value {
            text-align: right;
            font-weight: bold;
        }
        .totals-table .grand-total {
            font-size: 14px;
            color: #2f855a;
            border-top: 1px solid #333;
            padding-top: 8px;
        }
        .footer {
            margin-top: 50px;
            text-align: center;
            font-size: 10px;
            color: #718096;
            border-top: 1px solid #e2e8f0;
            padding-top: 10px;
        }
    </style>
</head>
<body>

<div class="container">
    <!-- Header -->
    <div class="header">
        <div class="company-info">
            @if($company)
                @if($company->logo)
                    <img src="{{ public_path('storage/' . $company->logo) }}" alt="Logo" style="max-height: 45px; max-width: 150px; margin-bottom: 8px;"><br>
                @endif
                <strong>{{ $company->name }}</strong><br>
                @if($company->cnpj) CNPJ: {{ $company->cnpj }}<br> @endif
                @if($company->address) {{ $company->address }}<br> @endif
                @if($company->phone || $company->email)
                    Contato: {{ $company->phone ?? '' }} {{ $company->phone && $company->email ? '|' : '' }} {{ $company->email ?? '' }}<br>
                @endif
                @if($company->website) Site: {{ $company->website }} @endif
            @else
                <strong>OrçaFácil</strong><br>
                CNPJ: 12.345.678/0001-90<br>
                Rua das Oliveiras, 1000 - Centro<br>
                São Paulo - SP | CEP: 01000-000<br>
                Contato: financeiro@empresa.com
            @endif
        </div>
        <div class="document-title">
            <h2>Nota Fiscal</h2>
            <div class="doc-number">{{ $invoice->invoice_number }}</div>
            <div style="margin-top: 8px;">
                Emissão: {{ $invoice->issued_date->format('d/m/Y') }}<br>
                Orçamento Ref: {{ $invoice->quote->quote_number }}
            </div>
        </div>
        <div class="clear"></div>
    </div>

    <!-- Client Info -->
    <div class="section">
        <div class="section-title">Dados do Destinatário</div>
        <table class="details-table">
            <tr>
                <td class="label">Cliente:</td>
                <td>{{ $invoice->client->name }}</td>
                <td class="label">CPF/CNPJ:</td>
                <td>{{ $invoice->client->document }}</td>
            </tr>
            <tr>
                <td class="label">E-mail:</td>
                <td>{{ $invoice->client->email }}</td>
                <td class="label">Telefone:</td>
                <td>{{ $invoice->client->phone }}</td>
            </tr>
            <tr>
                <td class="label">Endereço:</td>
                <td colspan="3">
                    {{ $invoice->client->street }}, {{ $invoice->client->number }} - 
                    {{ $invoice->client->city }} / {{ $invoice->client->state }}
                </td>
            </tr>
        </table>
    </div>

    <!-- Items -->
    <div class="section">
        <div class="section-title">Itens Faturados</div>
        <table class="items-table">
            <thead>
                <tr>
                    <th>Item / Descrição</th>
                    <th class="text-center" style="width: 10%;">Medida</th>
                    <th class="text-right" style="width: 15%;">Preço Unit.</th>
                    <th class="text-center" style="width: 12%;">Qtd.</th>
                    <th class="text-right" style="width: 18%;">Valor Total</th>
                </tr>
            </thead>
            <tbody>
                @php $subtotal = 0; @endphp
                @foreach($invoice->quote->items as $item)
                    @php $subtotal += $item->total_price; @endphp
                    <tr>
                        <td>
                            <strong>{{ $item->product->name }}</strong><br>
                            <span style="font-size: 10px; color: #718096;">{{ $item->product->description }}</span>
                        </td>
                        <td class="text-center">{{ $item->product->unit }}</td>
                        <td class="text-right">{{ $item->formatted_unit_price }}</td>
                        <td class="text-center">{{ $item->quantity }}</td>
                        <td class="text-right">{{ $item->formatted_total_price }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Summary block -->
    <div>
        <div style="float: left; width: 50%;">
            @if($invoice->quote->observations)
                <div style="font-size: 10px; color: #4a5568; margin-top: 10px;">
                    <strong>Observações do Orçamento:</strong><br>
                    {!! nl2br(e($invoice->quote->observations)) !!}
                </div>
            @endif
        </div>
        
        <div class="totals">
            <table class="totals-table">
                <tr>
                    <td class="label">Subtotal:</td>
                    <td class="value">R$ {{ number_format($subtotal, 2, ',', '.') }}</td>
                </tr>
                <tr>
                    <td class="label">Desconto Concedido:</td>
                    <td class="value text-danger">- {{ $invoice->quote->formatted_discount }}</td>
                </tr>
                <tr>
                    <td class="label">Impostos ({{ $invoice->quote->formatted_tax }}):</td>
                    @php
                        $subtotalWithDiscount = max(0, $subtotal - $invoice->quote->discount);
                        $taxAmount = $subtotalWithDiscount * ($invoice->quote->tax / 100);
                    @endphp
                    <td class="value">R$ {{ number_format($taxAmount, 2, ',', '.') }}</td>
                </tr>
                <tr class="grand-total">
                    <td class="label grand-total">Valor Faturado:</td>
                    <td class="value grand-total">{{ $invoice->formatted_total_amount }}</td>
                </tr>
            </table>
        </div>
        <div class="clear"></div>
    </div>

    <!-- Footer -->
    <div class="footer">
        Esta Nota Fiscal é um comprovante de faturamento de pedido gerado em {{ now()->format('d/m/Y H:i:s') }}.
        <div style="margin-top: 6px; padding-top: 5px; border-top: 1px solid #e2e8f0; text-align: center; font-size: 8px; color: #94a3b8;">
            Gerado por <span style="font-weight: 600; color: #64748b;">OrçaFácil</span>
        </div>
    </div>
</div>

</body>
</html>
