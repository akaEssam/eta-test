<!DOCTYPE html>
<html dir="rtl" lang="ar">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>احصائيات عامة</title>
</head>

<body>

    <table width="100%">
        <thead>
            <tr>
                <th colspan="7"> الاصول الثابتة </th>
            </tr>
            <tr>
                <th colspan="14"> ويتمثل هذا البند والبالغ رصيده{{ $totals[0] }} جنيهاً مصرياً فى تاريخ
                    {{ date('Y-m-d') }} فيما يلي
                    :</th>
            </tr>
            <tr>
                <th colspan="2"> الرقم المرجعي </th>
                <th colspan="2"> العنوان </th>
                <th colspan="2"> تاريخ الشراء </th>
                <th colspan="2"> السعر </th>
                <th colspan="2"> نسبة الاهلاك </th>
                <th colspan="2"> الوصف </th>
                <th colspan="2"> اجمالي قيمة الاهلاك </th>
            </tr>
        </thead>
        <tbody>
            @php
                $total = 0;
            @endphp
            @foreach ($Assets as $item)
                <tr>
                    <td colspan="2">{{ $item->id }}</td>
                    <td colspan="2">{{ $item->name }}</td>
                    <td colspan="2">{{ $item->purchase_date }}</td>
                    <td colspan="2">{{ $item->amount }}</td>
                    <td colspan="2">{{ $item->percentage }}</td>
                    <td colspan="2">{{ $item->description }}</td>
                    <td colspan="2">{{ $item->total }}</td>
                    @php
                        $total += $item->total_number;
                    @endphp
                </tr>
            @endforeach
            <tr>
                <td colspan="6"> اجمالي النقدية</td>
                <td colspan="8"> {{ \Auth::user()->priceFormat($total) }} </td>
            </tr>
        </tbody>
    </table>

    <hr>

    <table width="100%">
        <thead>
            <tr>
                <th colspan="6"> موردون واوراق دفع ودائنون اخرون </th>
            </tr>
            <tr>
                <th colspan="10"> ويتمثل هذا البند والبالغ رصيده{{ $totals[1] }} جنيهاً مصرياً فى تاريخ
                    {{ date('Y-m-d') }} فيما يلي
                    :</th>
            </tr>
            <tr>
                <th colspan="2"> الرقم المرجعي </th>
                <th colspan="2"> العنوان </th>
                <th colspan="2"> السعر </th>
                <th colspan="2"> الوصف </th>
                <th colspan="2"> التاريخ</th>
            </tr>
        </thead>
        <tbody>
            @php
                $total = 0;
            @endphp
            @foreach ($SuppliersPapers as $item)
                <tr>
                    <td colspan="2">{{ $item->id }}</td>
                    <td colspan="2">{{ $item->name }}</td>
                    <td colspan="2">{{ $item->amount }}</td>
                    <td colspan="2">{{ $item->description }}</td>
                    <td colspan="2">{{ $item->created_at->format('Y/M/d') }}</td>

                    @php
                        $total += $item->amount_number;
                    @endphp
                </tr>
            @endforeach
            <tr>
                <td colspan="4"> اجمالي النقدية</td>
                <td colspan="6"> {{ \Auth::user()->priceFormat($total) }} </td>
            </tr>
        </tbody>
    </table>

    <hr>

    <table width="100%">
        <thead>
            <tr>
                <th colspan="6">عملاء واوراق قبض ومدينون اخرون </th>
            </tr>
            <tr>

                <th colspan="10"> ويتمثل هذا البند والبالغ رصيده{{ $totals[2] }} جنيهاً مصرياً فى تاريخ
                    {{ date('Y-m-d') }} فيما يلي
                    :</th>
            </tr>

            <tr>
                <th colspan="2"> الرقم المرجعي </th>
                <th colspan="2"> العنوان </th>
                <th colspan="2"> السعر </th>
                <th colspan="2"> الوصف </th>
                <th colspan="2"> التاريخ</th>
            </tr>
        </thead>
        <tbody>
            @php
                $total = 0;
            @endphp
            @foreach ($CustomerPapers as $item)
                <tr>
                    <td colspan="2">{{ $item->id }}</td>
                    <td colspan="2">{{ $item->name }}</td>
                    <td colspan="2">{{ $item->amount }}</td>
                    <td colspan="2">{{ $item->description }}</td>
                    <td colspan="2">{{ $item->created_at->format('Y/M/d') }}</td>
                    @php
                        $total += $item->amount_number;
                    @endphp
                </tr>
            @endforeach
            <tr>
                <td colspan="4"> اجمالي النقدية</td>
                <td colspan="6"> {{ \Auth::user()->priceFormat($total) }} </td>
            </tr>
        </tbody>
    </table>

    <hr>

    <table width="100%">
        <thead>
            <tr>
                <th colspan="3"> النقدية بالصندوق والبنوك </th>
            </tr>
            <tr>
                <th colspan="6"> ويتمثل هذا البند والبالغ رصيده{{ $totals[3] }} جنيهاً مصرياً فى تاريخ
                    {{ date('Y-m-d') }} فيما يلي
                    :</th>
            </tr>
            <tr>
                <th colspan="2"> الرقم المرجعي </th>
                <th colspan="2">اسم البنك </th>
                <th colspan="2">اجمالي النقدية بالبنك</th>
            </tr>
        </thead>
        <tbody>
            @php
                $total = 0;
            @endphp
            @foreach ($bankAccounts as $item)
                <tr>
                    <td colspan="2">{{ $item->id }}</td>
                    <td colspan="2">{{ $item->bank_name }}</td>
                    <td colspan="2">{{ \Auth::user()->priceFormat($item->opening_balance) }}</td>
                </tr>
                @php
                    $total += $item->opening_balance;
                @endphp
            @endforeach
            <tr>
                <td colspan="4"> اجمالي النقدية</td>
                <td colspan="2"> {{ \Auth::user()->priceFormat($total) }} </td>
            </tr>
        </tbody>
    </table>


</body>

</html>
