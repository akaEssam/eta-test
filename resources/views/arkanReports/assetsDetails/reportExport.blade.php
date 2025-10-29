 <table class="table datatable">
     <thead>
         <tr>

             <th colspan="10">شركة ال ايه جم للانشطه الرياضيه
                 شركة مساهمة مصريه
                 بيان تحليل الاهلاكات عن عام {{ session()->get('assets_year') }}
             </th>

         </tr>
         <tr>
             <th colspan="2">النسبة</th>
             <th colspan="2">البيان</th>
             <th colspan="2">تكلفة الاصل</th>
             <th colspan="2">الاضافات</th>
             <th colspan="2">الاستبعادات</th>
             <th colspan="2">اجمالى تكلفة الاصل</th>
             <th colspan="2">مجمع أول المده</th>
             <th colspan="2">اهلاك العام</th>
             <th colspan="2">مجمع اهلاك اخر المده</th>
             <th colspan="2">الصافى</th>
         </tr>
     </thead>
     <tbody>
         @php
             $col1Total = 0;
             $col2Total = 0;
             $col3Total = 0;
             $col4Total = 0;
             $col5Total = 0;
             $col6Total = 0;
             $col7Total = 0;
             $col8Total = 0;
         @endphp

         @foreach ($assets as $asset)
             <tr>
                 <td colspan="2">{{ $asset->percentage ?? 0 }}%</td>
                 <td colspan="2">{{ $asset->name }}</td>
                 <td colspan="2">{{ \Auth::user()->priceFormat($asset->amount) }}</td>
                 @php
                     $remove = $asset->details->remove ?? 0;
                     $extra = $asset->details->extra ?? 0;

                     $previousYearsDepr = CalculateDeprecation($asset->purchase_date, session()->get('assets_year'), $asset->amount, $asset->percentage);
                     $currentYearsDepr = $asset->amount * ($asset->percentage / 100);
                     $originCost = $asset->amount + $extra + $remove;
                     $totalDepr = $previousYearsDepr + $currentYearsDepr;
                 @endphp

                 <td colspan="2">
                     {{ \Auth::user()->priceFormat($extra) }}
                 </td>
                 <td colspan="2">
                     {{ \Auth::user()->priceFormat($remove) }}
                 </td>
                 <td colspan="2">{{ \Auth::user()->priceFormat($originCost) }}</td>
                 <td colspan="2">{{ \Auth::user()->priceFormat($previousYearsDepr) }}</td>
                 <td colspan="2">{{ \Auth::user()->priceFormat($currentYearsDepr) }}</td>
                 <td colspan="2">{{ \Auth::user()->priceFormat($totalDepr) }}</td>
                 <td colspan="2">{{ \Auth::user()->priceFormat($originCost - $totalDepr) }}</td>
             </tr>

             @php
                 $col1Total += $asset->amount;
                 $col2Total += $extra;
                 $col3Total += $remove;
                 $col4Total += $originCost;
                 $col5Total += $previousYearsDepr;
                 $col6Total += $currentYearsDepr;
                 $col7Total += $totalDepr;
                 $col8Total += $originCost - $totalDepr;
             @endphp

         @endforeach
         <tr>
            <td colspan="4">الاجمالي</td>
            <td colspan="2">{{ \Auth::user()->priceFormat($col1Total/12) }}</td>
            <td colspan="2">{{ \Auth::user()->priceFormat($col2Total/12) }}</td>
            <td colspan="2">{{ \Auth::user()->priceFormat($col3Total/12) }}</td>
            <td colspan="2">{{ \Auth::user()->priceFormat($col4Total/12) }}</td>
            <td colspan="2">{{ \Auth::user()->priceFormat($col5Total/12) }}</td>
            <td colspan="2">{{ \Auth::user()->priceFormat($col6Total/12) }}</td>
            <td colspan="2">{{ \Auth::user()->priceFormat($col7Total/12) }}</td>
            <td colspan="2">{{ \Auth::user()->priceFormat($col8Total/12) }}</td>
        </tr>
     </tbody>
 </table>
