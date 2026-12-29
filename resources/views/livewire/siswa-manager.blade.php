<div>
   <div>
     <input 
        type="text" 
        wire:model.debounce.500ms="search" 
        class="form-control mb-3" 
        placeholder="Cari data..."
    />
    <table id="siswa-table" class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>No</th>
                <th>NIS</th>
                <th>Nama</th>
                <th>Sekolah</th>
                <th>Kelas</th>
                <th>Alamat</th>
                <th>Umur</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
              @foreach ($students as $index => $student)
                    <tr>
                        <td>{{ $students->firstItem() + $index }}</td>
                        <td>{{ $student->nis }}</td>
                        <td>{{ $student->nama }}</td>
                        <td>{{ $student->sekolah }}</td>
                        <td>{{ $student->kelas }}</td>
                         <td>{{ $student->alamat }}</td>
                          <td>{{ $student->umur }}</td>
                           <td>{{ $student->status }}</td>
                        <td>
                            <button wire:click="edit({{ $student->id }})" class="btn btn-warning btn-sm">Edit</button>
                            <button wire:click="delete({{ $student->id }})" class="btn btn-danger btn-sm">Hapus</button>
                        </td>
                    </tr>
                @endforeach
        </tbody>
    </table>
</div>

@push('scripts')

@endpush
 {{-- Do your work, then step back. --}}
</div>
