<?php

namespace App\Livewire;

use App\Models\Kelas;
use App\Models\Siswa;
use Livewire\Component;
use tbQuar\Facades\Quar;
use Livewire\WithPagination;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class SiswaManager extends Component
{
 use WithPagination;
   public $search = '';
    public $nama, $nis, $kelas_id, $tempat_lahir, $tanggal_lahir, $umur, $sekolah, $alamat, $nohp, $hobi = [];
    public $nama_ayah, $umur_ayah, $nohp_ayah, $nama_ibu, $umur_ibu, $nohp_ibu, $status = 'Pending';
    public $siswaId, $editMode = false, $qrCodeUrl;
    public $kelas;

    protected $rules = [
        'nis' => 'required|string|max:20|unique:siswas,nis',
        'nama' => 'required|string|max:255',
        'kelas_id' => 'required|exists:kelas,id',
        'tempat_lahir' => 'required|string|max:255',
        'tanggal_lahir' => 'required|date',
        'umur' => 'required|integer|min:0',
        'sekolah' => 'required|string|max:255',
        'alamat' => 'required|string|max:1000',
        'nohp' => 'required|string|max:15',
        'hobi' => 'nullable|array',
        'hobi.*' => 'string|max:255',
        'nama_ayah' => 'nullable|string|max:255',
        'umur_ayah' => 'nullable|integer|min:0',
        'nohp_ayah' => 'nullable|string|max:15',
        'nama_ibu' => 'nullable|string|max:255',
        'umur_ibu' => 'nullable|integer|min:0',
        'nohp_ibu' => 'nullable|string|max:15',
    ];

    public function mount()
    {
        $this->kelas = Kelas::all();
        $this->generateNextNis();
    }

    public function render()
    {
          $query = Siswa::query()
            ->select(['id', 'nis', 'nama', 'status', 'kelas_id', 'alamat', 'umur', 'sekolah'])
            ->with('class') // Pastikan relasi 'kelas' terdefinisi di model Siswa
            ->when($this->search, function ($q) {
                $q->where('nama', 'like', '%' . $this->search . '%')
                  ->orWhere('nis', 'like', '%' . $this->search . '%');
            });

        $data = $query->paginate(10);

        return view('livewire.siswa-manager', compact('data'));
     
    }

    public function generateNextNis()
    {
        $currentYearMonth = date('Ym');
        $existingNis = Siswa::where('nis', 'LIKE', "{$currentYearMonth}%")
            ->orderBy('nis', 'desc')
            ->pluck('nis')
            ->first();

        $nextNumber = $existingNis ? intval(substr($existingNis, -4)) + 1 : 1;
        $this->nis = $currentYearMonth . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
    }

    public function store()
    {
        $this->validate();

        DB::transaction(function () {
            $student = Siswa::create([
                'nis' => $this->nis,
                'nama' => $this->nama,
                'kelas_id' => $this->kelas_id,
                'tempat_lahir' => $this->tempat_lahir,
                'tanggal_lahir' => $this->tanggal_lahir,
                'umur' => $this->umur,
                'sekolah' => $this->sekolah,
                'alamat' => $this->alamat,
                'nohp' => $this->nohp,
                'hobi' => json_encode($this->hobi),
                'status' => $this->status,
            ]);

            $student->details()->create([
                'nama_ayah' => $this->nama_ayah,
                'umur_ayah' => $this->umur_ayah,
                'nohp_ayah' => $this->nohp_ayah,
                'nama_ibu' => $this->nama_ibu,
                'umur_ibu' => $this->umur_ibu,
                'nohp_ibu' => $this->nohp_ibu,
            ]);

            $this->generateQrCode($student);
            // event(new StudentUpdated($student));

            $this->resetForm();
            $this->emit('success', 'Siswa berhasil ditambahkan!');
        });
    }

    public function edit($id)
    {
        $student = Siswa::with('details')->findOrFail($id);
        $this->fill($student->toArray());
        $this->siswaId = $student->id;
        $this->editMode = true;
    }

    public function update()
    {
        $this->validate();

        $student = Siswa::findOrFail($this->siswaId);

        DB::transaction(function () use ($student) {
            $student->update([
                'nama' => $this->nama,
                'kelas_id' => $this->kelas_id,
                'tempat_lahir' => $this->tempat_lahir,
                'tanggal_lahir' => $this->tanggal_lahir,
                'umur' => $this->umur,
                'sekolah' => $this->sekolah,
                'alamat' => $this->alamat,
                'nohp' => $this->nohp,
                'hobi' => json_encode($this->hobi),
                'status' => $this->status,
            ]);

            $student->details->update([
                'nama_ayah' => $this->nama_ayah,
                'umur_ayah' => $this->umur_ayah,
                'nohp_ayah' => $this->nohp_ayah,
                'nama_ibu' => $this->nama_ibu,
                'umur_ibu' => $this->umur_ibu,
                'nohp_ibu' => $this->nohp_ibu,
            ]);

            $this->generateQrCode($student);
            $this->resetForm();
            $this->emit('success', 'Data siswa berhasil diperbarui!');
        });
    }

    public function delete($id)
    {
        $student = Siswa::findOrFail($id);
        $student->delete();
        $this->emit('success', 'Siswa berhasil dihapus!');
    }

    private function generateQrCode($student)
    {
        $qrCodeDir = storage_path('app/public/qr-code-images');
        $sanitizedNama = preg_replace('/[^A-Za-z0-9_\-]/', '_', $student->nama);
        $qrFileName = "{$sanitizedNama}_{$student->nis}.png";
        $qrFilePath = "{$qrCodeDir}/{$qrFileName}";

        if (File::exists($qrCodeDir)) {
            File::makeDirectory($qrCodeDir, 0755, true);
        }

        Quar::format('png')
            ->color(155, 155, 200)
            ->size(200)
            ->eye('rounded')
            ->generate("NIS: {$student->nis}, Nama: {$student->nama}", $qrFilePath);

        $student->update(['qr_code' => url("storage/qr-code-images/{$qrFileName}")]);
    }

    private function resetForm()
    {
        $this->reset(['nama', 'nis', 'kelas_id', 'tempat_lahir', 'tanggal_lahir', 'umur', 'sekolah', 'alamat', 'nohp', 'hobi', 'nama_ayah', 'umur_ayah', 'nohp_ayah', 'nama_ibu', 'umur_ibu', 'nohp_ibu', 'status', 'editMode', 'siswaId', 'qrCodeUrl']);
    }
}
