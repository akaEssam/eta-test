<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Log Statistics</title>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
    <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
</head>

<body>

    @php
        $branches = ['arkan', 'giza', 'downtown'];
        @endphp
    @foreach ($branches as $branch)

    <h3>{{ strtoupper($branch) }} Api's</h3>
        @php
            $data = [
                ['title' => 'list Invoice', 'success' => setApiStatistics('list Invoice', $branch, 1), 'faild' => setApiStatistics('list Invoice', $branch, 0)],
                ['title' => 'create Invoice', 'success' => setApiStatistics('create Invoice', $branch, 1), 'faild' => setApiStatistics('create Invoice', $branch, 0)],
                ['title' => 'update Invoice', 'success' => setApiStatistics('update Invoice', $branch, 1), 'faild' => setApiStatistics('update Invoice', $branch, 0)],
                ['title' => 'delete Invoice', 'success' => setApiStatistics('destroy Invoice', $branch, 1), 'faild' => setApiStatistics('destroy Invoice', $branch, 0)],

                ['title' => 'list plan', 'success' => setApiStatistics('list plan', $branch, 1), 'faild' => setApiStatistics('list plan', $branch, 0)],
                ['title' => 'create plan', 'success' => setApiStatistics('create plan', $branch, 1), 'faild' => setApiStatistics('create plan', $branch, 0)],
                ['title' => 'update plan', 'success' => setApiStatistics('update plan', $branch, 1), 'faild' => setApiStatistics('update plan', $branch, 0)],
                ['title' => 'delete plan', 'success' => setApiStatistics('destroy plan', $branch, 1), 'faild' => setApiStatistics('destroy plan', $branch, 0)],

                ['title' => 'list package', 'success' => setApiStatistics('list package', $branch, 1), 'faild' => setApiStatistics('list package', $branch, 0)],
                ['title' => 'create package', 'success' => setApiStatistics('create package', $branch, 1), 'faild' => setApiStatistics('create package', $branch, 0)],
                ['title' => 'update package', 'success' => setApiStatistics('update package', $branch, 1), 'faild' => setApiStatistics('update package', $branch, 0)],
                ['title' => 'delete package', 'success' => setApiStatistics('destroy package', $branch, 1), 'faild' => setApiStatistics('destroy package', $branch, 0)],
            ];
        @endphp

        <table id="example" class="display" style="width:100%">
            <thead>
                <tr>
                    <th>Api Title</th>
                    <th># Success Hit</th>
                    <th># Faild Hit</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($data as $item)
                    <tr>
                        <td>{{ $item['title'] }}</td>
                        <td>{{ $item['success'] }}</td>
                        <td>{{ $item['faild'] }}</td>
                    </tr>
                @endforeach
            </tbody>

        </table>
        <br>
        @endforeach
</body>
<script>
    // $(document).ready(function() {
    //     $('#example').DataTable();
    // });
</script>

</html>
