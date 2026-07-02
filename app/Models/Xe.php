<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Xe extends Model
{
    protected $table = 'xe';
    protected $primaryKey = 'XeID';
    protected $guarded = [];
    public $timestamps = true;

    // ==========================================
    // RELATIONSHIPS (Mối quan hệ Database)
    // ==========================================

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'KhachHangID', 'KhachHangID');
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'NhanVienID', 'NhanVienID');
    }

    public function histories()
    {
        return $this->hasMany(StatusHistory::class, 'DoiTuongID', 'XeID')
                    ->where('LoaiDoiTuong', 'Xe')
                    ->orderBy('ThoiGian', 'desc');
    }

    public function baoHanh() 
    {
        return $this->hasOne(BaoHanh::class, 'XeID', 'XeID');
    }

    public function images()
    {
        return $this->hasMany(CarImage::class, 'XeID', 'XeID');
    }

    // ==========================================
    // OPTIONS HELPER (Các danh mục tùy chọn)
    // ==========================================

    public function getColorOptions()
    {
        return ['Trắng', 'Đen', 'Đỏ', 'Xanh', 'Bạc', 'Vàng', 'Kem', 'Xám'];
    }

    public function getInteriorOptions()
    {
        return ['Đen', 'Kem', 'Be', 'Nâu', 'Đỏ', 'Xám', 'Xanh'];
    }

    public function getFuelOptions()
    {
        return ['Xăng', 'Dầu', 'Hybrid', 'Điện'];
    }

    public function getTransmissionOptions()
    {
        return ['Số sàn', 'Số tự động', 'CVT', 'AT'];
    }

    public function getStatusOptions()
    {
        return ['Tot', 'Kha', 'CanSuaChua', 'HongNang'];
    }

    public function getStateOptions()
    {
        return [
            'ChoBan'       => 'Chờ bán',
            'DaBan'        => 'Đã bán',
            'DaMua'        => 'Đã mua',
            'DangSuaChua'  => 'Đang sửa chữa',
            'DangTrungBay' => 'Đang trưng bày',
        ];
    }

    // ==========================================
    // ACCESSORS & MUTATORS (Định dạng dữ liệu đầu ra/vào)
    // ==========================================

    // Đã giải quyết lỗi trùng hàm và lỗi thiếu dấu ";" từ image_23fe9f.png
    public function getStatusBadgeAttribute()
    {
        $text = $this->TrangThaiXe ?? 'ChoBan';
        $states = $this->getStateOptions();
        $color = match ($text) {
            'ChoBan'       => 'badge-warning',
            'DaBan'        => 'badge-success',
            'DaMua'        => 'badge-info',
            'DangSuaChua'  => 'badge-danger',
            'DangTrungBay' => 'badge-primary',
            default        => 'badge-secondary',
        };
        return '<span class="badge ' . $color . '">' . ($states[$text] ?? $text) . '</span>';
    }

    // Đã giải quyết lỗi trùng hàm và bổ sung dấu ";" hợp lệ cuối block match
    public function getStatusClassAttribute()
    {
        return match ($this->TrangThaiXe ?? 'ChoBan') {
            'ChoBan'       => 'text-warning',
            'DaBan'        => 'text-success',
            'DaMua'        => 'text-info',
            'DangSuaChua'  => 'text-danger',
            'DangTrungBay' => 'text-primary',
            default        => 'text-secondary',
        };
    }

    public function getFullInfoAttribute()
    {
        return $this->HangSanXuat . ' ' . $this->DongXe . ' ' . $this->NamSanXuat
            . ' - ' . number_format($this->GiaBan, 0, ',', '.') . ' VNĐ';
    }

    public function getPrimaryImageAttribute()
    {
        $firstImage = $this->images->first();
        return $firstImage ? $firstImage->DuongDan : null;
    }

    // Tránh xung đột trực tiếp với thuộc tính mảng ảnh mã hóa cứng nếu có đầu vào JSON
    public function getImagesJsonAttribute()
    {
        return $this->attributes['DuongDanAnh'] ? json_decode($this->attributes['DuongDanAnh'], true) : [];
    }

    public function setImagesJsonAttribute($value)
    {
        $this->attributes['DuongDanAnh'] = $value ? json_encode($value) : null;
    }

    public function getPriceAttribute($value)
    {
        return $value ?? 0;
    }

    public function getKmAttribute($value)
    {
        return $value ?? 0;
    }

    public function getSalePriceAttribute($value)
    {
        return $value ?? $this->GiaBan;
    }

    public function getPurchasePriceAttribute($value)
    {
        return $value ?? $this->GiaMua;
    }

    // ==========================================
    // LOCAL SCOPES (Bộ lọc truy vấn nâng cao)
    // ==========================================

    public function scopeActive($query)
    {
        return $query->where('TrangThaiXe', 'ChoBan');
    }

    public function scopeForSale($query)
    {
        return $query->where('TrangThaiXe', 'ChoBan');
    }

    public function scopeByCustomer($query, $customerId)
    {
        return $query->where('KhachHangID', $customerId);
    }

    public function scopeByEmployee($query, $employeeId)
    {
        return $query->where('NhanVienID', $employeeId);
    }

    public function scopeByStatus($query, $status)
    {
        return $query->where('TrangThaiXe', $status);
    }

    public function scopeByPriceRange($query, $min, $max)
    {
        return $query->whereBetween('GiaBan', [$min, $max]);
    }

    public function scopeByYearRange($query, $min, $max)
    {
        return $query->whereBetween('NamSanXuat', [$min, $max]);
    }

    public function scopeWithImages($query)
    {
        return $query->with('images');
    }

    public function scopeWithPrimaryImage($query)
    {
        return $query->with('images'); // Nạp quan hệ liên đới ảnh
    }

    public function scopeWithWarranty($query)
    {
        return $query->whereHas('baoHanh', function ($q) {
            $q->where('TrangThai', 'HieuLuc');
        });
    }

    public function scopeWithoutWarranty($query)
    {
        return $query->whereDoesntHave('baoHanh', function ($q) {
            $q->where('TrangThai', 'HieuLuc');
        });
    }   

    public function scopeSearch($query, $keyword)
    {
        return $query->where('HangSanXuat', 'LIKE', "%$keyword%")
                    ->orWhere('DongXe', 'LIKE', "%$keyword%")
                    ->orWhere('BienSo', 'LIKE', "%$keyword%")
                    ->orWhere('SoKhung', 'LIKE', "%$keyword%")
                    ->orWhere('SoMay', 'LIKE', "%$keyword%")
                    ->orWhere('MauSac', 'LIKE', "%$keyword%");
    }

    public function scopeByCondition($query, $conditions)
    {
        if (!empty($conditions)) {
            if (isset($conditions['HangSanXuat'])) {
                $query->where('HangSanXuat', $conditions['HangSanXuat']);
            }
            if (isset($conditions['DongXe'])) {
                $query->where('DongXe', $conditions['DongXe']);
            }
            if (isset($conditions['NamSanXuatTu'])) {
                $query->where('NamSanXuat', '>=', $conditions['NamSanXuatTu']);
            }
            if (isset($conditions['NamSanXuatDen'])) {
                $query->where('NamSanXuat', '<=', $conditions['NamSanXuatDen']);
            }
            if (isset($conditions['GiaBanTu'])) {
                $query->where('GiaBan', '>=', $conditions['GiaBanTu']);
            }
            if (isset($conditions['GiaBanDen'])) {
                $query->where('GiaBan', '<=', $conditions['GiaBanDen']);
            }
            if (isset($conditions['TrangThaiXe'])) {
                $query->where('TrangThaiXe', $conditions['TrangThaiXe']);
            }
            if (isset($conditions['CoBaoHanh']) && $conditions['CoBaoHanh'] == 1) {
                $query->whereHas('baoHanh');
            }
            if (isset($conditions['KhongBaoHanh']) && $conditions['KhongBaoHanh'] == 1) {
                $query->whereDoesntHave('baoHanh');
            }
            if (isset($conditions['KMTu'])) {
                $query->where('SoKmDaChay', '>=', $conditions['KMTu']);
            }
            if (isset($conditions['KMDen'])) {
                $query->where('SoKmDaChay', '<=', $conditions['KMDen']);
            }
        }
        return $query;
    }

    // ==========================================
    // UTILITY METHODS (Hàm bổ trợ logic)
    // ==========================================

    public function hasWarranty()
    {
        return $this->baoHanh()->exists();
    }
}