<!DOCTYPE html>
<html dir="rtl" lang="ar">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title> قائمة الدخل</title>
</head>

<body>

    <table width="100%">
        <thead>
            <tr>
                <th colspan="6"> قائمة الدخل عن السنة المالية المنتهية فى {{ $date }} </th>
            </tr>

            <tr>
                <th colspan="4"> البند </th>
                <th colspan="2"> اجمالي قيمة الدخل </th>
            </tr>
        </thead>
        <tbody>

            <tr>
                <td colspan="4"> اجمالي اهلاك الاصول لجميع الفروع</td>
                <td colspan="2">{{ $assetsTotal }}</td>
            </tr>

            <tr>
                <td colspan="4"> مصروفات إدارية وعمومية</td>
                <td colspan="2">{{ $expenses }}</td>
            </tr>

             <tr>
                <td colspan="4"> اجمالي ايرادات الفواتير العامة  </td>
                <td colspan="2">{{ \Auth::user()->priceFormat($systemInvoices) }}</td>
            </tr>
 
            @if (!is_null($arkanTotalincome))
                <tr>
                    <td colspan="4"> اجمالي ايرادات فرع اركان</td>
                    <td colspan="2">{{ \Auth::user()->priceFormat($arkanTotalincome) }}</td>
                </tr>
            @endif

            @if (!is_null($newGizaIncome))
                <tr>
                    <td colspan="4"> اجمالي ايرادات فرع الجيزة الجديدة</td>
                    <td colspan="2">{{ \Auth::user()->priceFormat($newGizaIncome) }}</td>
                </tr>
            @endif

            @if (!is_null($downTownIncome))
                <tr>
                    <td colspan="4"> اجمالي ايرادات فرع الدون تاون</td>
                    <td colspan="2">{{ \Auth::user()->priceFormat($downTownIncome) }}</td>
                </tr>
            @endif

        </tbody>
    </table>
</body>

</html>
