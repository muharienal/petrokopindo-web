<?php

namespace App\Support;

/** Memadankan istilah Inggris dan Mandarin dalam pertanyaan pengunjung ke istilah Indonesia yang dikenali asisten. */
class Terms
{
    private const EN = [
        'how much' => 'berapa harga', 'price list' => 'harga', 'prices' => 'harga', 'price' => 'harga', 'pricing' => 'harga', 'costs' => 'harga', 'cost' => 'harga', 'rates' => 'harga', 'rate' => 'harga', 'fee' => 'harga', 'expensive' => 'harga',
        'request a quote' => 'minta penawaran', 'quotation' => 'penawaran', 'quote' => 'penawaran', 'i want to rent' => 'mau sewa', 'i need to rent' => 'mau sewa',
        'rental terms' => 'ketentuan sewa', 'terms' => 'ketentuan', 'minimum rental' => 'minimal sewa', 'renting' => 'sewa', 'rental' => 'sewa', 'rent' => 'sewa', 'hire' => 'sewa', 'include operator' => 'termasuk operator', 'operators' => 'operator', 'fuel' => 'bbm', 'included' => 'termasuk',
        'heavy equipment' => 'alat berat', 'machinery' => 'alat berat', 'equipment' => 'alat', 'forklifts' => 'forklift', 'fork lift' => 'forklift', 'wheel loaders' => 'wheel loader', 'excavators' => 'excavator', 'digger' => 'excavator', 'load of' => 'muatan', 'load' => 'muatan', 'weighs' => 'berat', 'weight' => 'berat', 'lift' => 'angkat', 'tonnes' => 'ton', 'tonne' => 'ton', 'tons' => 'ton', 'capacity' => 'kapasitas', 'specifications' => 'spesifikasi', 'specs' => 'spesifikasi',
        'types of truck' => 'jenis truk', 'types of trucks' => 'jenis truk', 'trucks' => 'truk', 'truck' => 'truk', 'trucking' => 'angkutan truk', 'trailers' => 'trailer', 'transport' => 'angkutan', 'shipping' => 'kirim', 'ship' => 'kirim', 'deliver' => 'kirim', 'delivery' => 'pengiriman',
        'warehouses' => 'gudang', 'warehouse' => 'gudang', 'warehousing' => 'pergudangan', 'storage' => 'gudang', 'bagging' => 'pengantongan', 'fertiliser' => 'pupuk', 'fertilizer' => 'pupuk',
        'hazardous waste' => 'limbah b3', 'medical waste' => 'limbah medis', 'waste' => 'limbah', 'hazardous' => 'b3',
        'office hours' => 'jam kantor', 'opening hours' => 'jam buka', 'working hours' => 'jam kerja', 'what time' => 'jam buka', 'head office' => 'kantor pusat', 'where are you' => 'lokasi kantor', 'where is' => 'lokasi', 'where are' => 'lokasi', 'address' => 'alamat', 'location' => 'lokasi', 'office' => 'kantor', 'outside gresik' => 'luar gresik',
        'phone number' => 'nomor telepon', 'phone' => 'telepon', 'contact' => 'kontak', 'talk to' => 'bicara dengan', 'speak to' => 'bicara dengan', 'someone' => 'orang', 'human' => 'orang', 'person' => 'orang', 'sales' => 'sales',
        'what services' => 'layanan apa saja', 'which services' => 'layanan apa saja', 'what do you do' => 'layanan apa saja', 'services' => 'layanan', 'line of business' => 'bidang usaha',
        'job openings' => 'lowongan', 'job' => 'lowongan', 'jobs' => 'lowongan', 'vacancies' => 'lowongan', 'vacancy' => 'lowongan', 'careers' => 'karier', 'career' => 'karier', 'hiring' => 'lowongan', 'internship' => 'magang', 'how to apply' => 'cara melamar', 'apply' => 'melamar', 'recruitment stages' => 'tahapan rekrutmen', 'recruitment' => 'rekrutmen', 'scam' => 'penipuan', 'fraudulent' => 'penipuan',
        'certificates' => 'sertifikat', 'certificate' => 'sertifikat', 'certified' => 'sertifikat', 'licences' => 'izin', 'licenses' => 'izin', 'licence' => 'izin', 'license' => 'izin', 'permit' => 'izin', 'legal status' => 'legalitas', 'legal' => 'legalitas', 'tax number' => 'npwp',
        'president director' => 'direksi', 'president' => '', 'outside java' => 'luar jawa', 'java' => 'jawa', 'include' => 'termasuk', 'includes' => 'termasuk', 'price include fuel' => 'harga termasuk bbm',
        'directors' => 'direksi', 'director' => 'direksi', 'ceo' => 'direksi', 'management' => 'direksi', 'clients' => 'klien', 'client' => 'klien', 'customers' => 'klien', 'partners' => 'klien', 'founded' => 'berdiri', 'established' => 'berdiri', 'history' => 'sejarah', 'vision' => 'visi', 'mission' => 'misi', 'values' => 'nilai', 'awards' => 'penghargaan', 'award' => 'penghargaan', 'employees' => 'karyawan', 'staff' => 'karyawan', 'group companies' => 'perusahaan dalam grup', 'subsidiaries' => 'anak perusahaan', 'safety' => 'k3', 'company profile' => 'company profile', 'document' => 'dokumen', 'documents' => 'dokumen',
        'workshop' => 'bengkel', 'repair' => 'servis', 'broke down' => 'mogok', 'broken down' => 'mogok', 'breakdown' => 'mogok', 'emergency' => 'darurat', 'car' => 'mobil',
        'report a violation' => 'lapor pelanggaran', 'report corruption' => 'lapor korupsi', 'violation' => 'pelanggaran', 'track a report' => 'lacak laporan', 'report status' => 'status laporan', 'report' => 'lapor',
        'thank you' => 'terima kasih', 'thanks' => 'terima kasih', 'good morning' => 'selamat pagi', 'hello' => 'halo', 'who are you' => 'siapa kamu', 'are you a bot' => 'ini bot', 'who' => '', 'what' => '', 'which' => '', 'when' => '', 'how' => '', 'does' => '', 'do' => '', 'you' => '', 'your' => '', 'have' => '', 'can' => '', 'i' => '', 'my' => '', 'are' => '', 'was' => '', 'there' => '', 'any' => '', 'for' => '', 'to' => '', 'in' => '', 'and' => '', 'with' => '', 'need' => '', 'me' => '', 'it' => '', 'many' => '', 'please' => '', 'tell' => '', 'about' => '', 'an' => '', 'at' => '', 'on' => '', 'much' => '',
    ];

    private const ZH = [
        '多少钱' => 'harga', '价格' => 'harga', '费用' => 'harga', '报价' => 'penawaran', '租金' => 'harga sewa', '租赁条款' => 'ketentuan sewa', '条款' => 'ketentuan', '最低租' => 'minimal sewa', '租赁' => 'sewa', '租用' => 'sewa', '出租' => 'sewa', '租' => 'sewa', '操作员' => 'termasuk operator', '燃油' => 'termasuk bbm',
        '重型设备' => 'alat berat', '设备' => 'alat', '叉车' => 'forklift', '装载机' => 'wheel loader', '挖掘机' => 'excavator', '挖机' => 'excavator', '货物重' => 'muatan', '载重' => 'kapasitas', '货物' => 'barang', '立方米' => 'kubik', '公吨' => 'ton', '吨' => 'ton',
        '卡车类型' => 'jenis truk', '哪些卡车' => 'jenis truk', '卡车' => 'truk', '拖车' => 'trailer', '货车' => 'truk', '运输' => 'angkutan', '配送' => 'pengiriman', '仓库' => 'gudang', '仓储' => 'gudang', '灌包' => 'pengantongan', '化肥' => 'pupuk',
        '危险废物' => 'limbah b3', '医疗废物' => 'limbah medis', '废物' => 'limbah', '营业时间' => 'jam buka', '办公时间' => 'jam kantor', '几点' => 'jam buka', '总部' => 'kantor pusat', '地址' => 'alamat', '在哪里' => 'lokasi', '在哪' => 'lokasi', '位置' => 'lokasi', '办公室' => 'kantor',
        '电话' => 'telepon', '联系方式' => 'kontak', '联系人' => 'kontak', '联系' => 'kontak', '人工' => 'bicara dengan orang', '客服' => 'admin', '哪些服务' => 'layanan apa saja', '什么服务' => 'layanan apa saja', '服务' => 'layanan', '业务' => 'bidang usaha',
        '招聘流程' => 'tahapan rekrutmen', '如何申请' => 'cara melamar', '应聘' => 'melamar', '招聘' => 'lowongan', '职位' => 'lowongan', '工作机会' => 'lowongan', '实习' => 'magang', '诈骗' => 'penipuan', '证书' => 'sertifikat', '认证' => 'sertifikat', '许可' => 'izin', '资质' => 'legalitas',
        '董事' => 'direksi', '总裁' => 'direksi', '总经理' => 'direksi', '领导' => 'direksi', '客户' => 'klien', '成立' => 'berdiri', '历史' => 'sejarah', '愿景' => 'visi', '使命' => 'misi', '价值观' => 'nilai', '奖' => 'penghargaan', '员工' => 'karyawan', '子公司' => 'perusahaan dalam grup', '安全' => 'k3', '公司简介' => 'company profile', '文件' => 'dokumen',
        '维修' => 'bengkel', '抛锚' => 'mogok', '故障' => 'mogok', '紧急' => 'darurat', '查询举报' => 'lacak laporan', '举报进度' => 'status laporan', '举报' => 'lapor pelanggaran', '谢谢' => 'terima kasih', '你好' => 'halo', '您好' => 'halo', '你是谁' => 'siapa kamu',
        '锦石以外' => 'luar gresik', '锦石' => 'gresik', '楠榜' => 'lampung', '巴东' => 'padang', '望加锡' => 'makassar', '爪哇' => 'jawa', '苏门答腊' => 'sumatra', '加里曼丹' => 'kalimantan', '泗水' => 'surabaya', '雅加达' => 'jakarta',
    ];

    public static function toIndonesian(string $question): string
    {
        return match (Tr::lang()) {
            'en' => self::english($question),
            'zh' => trim(preg_replace(['/\p{Script=Han}+|\p{P}+(?!\d)/u', '/\s+/u'], ' ', strtr($question, array_map(fn ($v) => " $v ", self::ZH)))),
            default => $question,
        };
    }

    private static function english(string $question): string
    {
        static $pattern;
        $pattern ??= '/(?<![\p{L}\p{N}])('.collect(self::EN)->keys()->sortByDesc(fn ($k) => strlen($k))->map(fn ($k) => preg_quote($k, '/'))->join('|').')(?![\p{L}\p{N}])/iu';

        return trim(preg_replace('/\s+/u', ' ', preg_replace_callback($pattern, fn ($m) => self::EN[mb_strtolower($m[1])], $question)));
    }
}
