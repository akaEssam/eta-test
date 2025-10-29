 <div class="row">
   <div class="col-xl-12">
     <div class="card">
       <div class="card-body table-border-style">
         <div class="table-responsive">
           <table class="table datatable">
             <thead>
               <tr>
                 <th> {{ __('Journal ID') }}</th>
                 <th> {{ __('Date') }}</th>
                 <th> {{ __('Amount') }}</th>
                 <th> {{ __('Description') }}</th>
                 <th> {{ __('Branch') }}</th>
                 <th> {{ __('Status') }}</th>

               </tr>
             </thead>
             <tbody>
               @foreach ($journalEntries as $journalEntry)
                 <tr>
                   <td class="Id">
                     <a class="btn btn-outline-primary"
                       href="{{ route('journal-entry.show', $journalEntry->id) }}">{{ AUth()->user()->journalNumberFormat($journalEntry->journal_id, \Carbon\Carbon::parse($journalEntry->date)->format('Y')) }}</a>
                   </td>
                   <td>{{ Auth::user()->dateFormat($journalEntry->date) }}</td>
                   <td>
                     {{ \Auth::user()->priceFormat($journalEntry->totalCredit()) }}
                   </td>
                   <td>{{ !empty($journalEntry->description) ? $journalEntry->description : '-' }}
                   </td>
                   <td>{{ $journalEntry->Branchs->name ?? '' }}</td>
                   <td>@php  echo ($journalEntry->status == 0)?__('pending'):__('approved')@endphp </td>
                 </tr>
               @endforeach
             </tbody>
           </table>
         </div>
       </div>
     </div>
   </div>
 </div>
