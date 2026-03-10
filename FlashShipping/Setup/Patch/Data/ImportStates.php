<?php


namespace MkMage\FlashShipping\Setup\Patch\Data;


use Magento\Eav\Setup\EavSetup;
use Magento\Eav\Setup\EavSetupFactory;
use Magento\Framework\Setup\ModuleDataSetupInterface;
use Magento\Framework\Setup\Patch\DataPatchInterface;

class ImportStates implements DataPatchInterface
{
    /**
     * ModuleDataSetupInterface
     *
     * @var ModuleDataSetupInterface
     */
    private $moduleDataSetup;
    /**
     * EavSetupFactory
     *
     * @var EavSetupFactory
     */
    private $eavSetupFactory;

    /**
     * @param ModuleDataSetupInterface $moduleDataSetup
     * @param EavSetupFactory $eavSetupFactory
     */
    public function __construct(
        ModuleDataSetupInterface $moduleDataSetup,
    )
    {
        $this->moduleDataSetup = $moduleDataSetup;
    }

    /**
     * {@inheritdoc}
     */
    public static function getDependencies()
    {
        return [];
    }

    /**
     * {@inheritdoc}
     */
    public function apply()
    {
        /** @var EavSetup $eavSetup */
        $data = [
            [
                'country' => 'TH',
                'code' => 37,
                'en_name' => 'Amnat Charoen',
                'thai_name' => 'อำนาจเจริญ'
            ],
            [
                'country' => 'TH',
                'code' => 15,
                'en_name' => 'Ang Thong',
                'thai_name' => 'อ่างทอง'
            ],
            [
                'country' => 'TH',
                'code' => 14,
                'en_name' => 'Ayutthaya',
                'thai_name' => 'อยุธยา'
            ],
            [
                'country' => 'TH',
                'code' => 38,
                'en_name' => 'Bueng Kan',
                'thai_name' => 'บึงกาฬ'
            ],
            [
                'country' => 'TH',
                'code' => 31,
                'en_name' => 'Buri Ram',
                'thai_name' => 'บุรีรัมย์'
            ],
            [
                'country' => 'TH',
                'code' => 24,
                'en_name' => 'Chachoengsao',
                'thai_name' => 'ฉะเชิงเทรา'
            ],
            [
                'country' => 'TH',
                'code' => 18,
                'en_name' => 'Chai Nat',
                'thai_name' => 'ชัยนาท'
            ],
            [
                'country' => 'TH',
                'code' => 36,
                'en_name' => 'Chaiyaphum',
                'thai_name' => 'ชัยภูมิ'
            ],
            [
                'country' => 'TH',
                'code' => 81,
                'en_name' => 'Changwat Krabi',
                'thai_name' => 'จังหวัดกระบี่'
            ],
            [
                'country' => 'TH',
                'code' => 22,
                'en_name' => 'Chanthaburi',
                'thai_name' => 'จันทบุรี'
            ],
            [
                'country' => 'TH',
                'code' => 50,
                'en_name' => 'Chiang Mai',
                'thai_name' => 'เชียงใหม่'
            ],
            [
                'country' => 'TH',
                'code' => 57,
                'en_name' => 'Chiang Rai',
                'thai_name' => 'เชียงราย'
            ],
            [
                'country' => 'TH',
                'code' => 20,
                'en_name' => 'Chon Buri',
                'thai_name' => 'ชลบุรี'
            ],
            [
                'country' => 'TH',
                'code' => 86,
                'en_name' => 'Chumphon',
                'thai_name' => 'ชุมพร'
            ],
            [
                'country' => 'TH',
                'code' => 46,
                'en_name' => 'Kalasin',
                'thai_name' => 'กาฬสินธุ์'
            ],
            [
                'country' => 'TH',
                'code' => 62,
                'en_name' => 'Kamphaeng Phet',
                'thai_name' => 'กำแพงเพชร'
            ],
            [
                'country' => 'TH',
                'code' => 71,
                'en_name' => 'Kanchanaburi',
                'thai_name' => 'กาญจนบุรี'
            ],
            [
                'country' => 'TH',
                'code' => 40,
                'en_name' => 'Khon Kaen',
                'thai_name' => 'ขอนแก่น'
            ],
            [
                'country' => 'TH',
                'code' => 10,
                'en_name' => 'Bangkok',
                'thai_name' => 'กรุงเทพฯ'
            ],
            [
                'country' => 'TH',
                'code' => 52,
                'en_name' => 'Lampang',
                'thai_name' => 'ลำปาง'
            ],
            [
                'country' => 'TH',
                'code' => 51,
                'en_name' => 'Lamphun',
                'thai_name' => 'ลำพูน'
            ],
            [
                'country' => 'TH',
                'code' => 42,
                'en_name' => 'Loei',
                'thai_name' => 'เลย'
            ],
            [
                'country' => 'TH',
                'code' => 16,
                'en_name' => 'Lop Buri',
                'thai_name' => 'ลพบุรี'
            ],
            [
                'country' => 'TH',
                'code' => 58,
                'en_name' => 'Mae Hong Son',
                'thai_name' => 'แม่ฮ่องสอน'
            ],
            [
                'country' => 'TH',
                'code' => 44,
                'en_name' => 'Maha Sarakham',
                'thai_name' => 'มหาสารคาม'
            ],
            [
                'country' => 'TH',
                'code' => 49,
                'en_name' => 'Mukdahan',
                'thai_name' => 'มุกดาหาร'
            ],
            [
                'country' => 'TH',
                'code' => 26,
                'en_name' => 'Nakhon Nayok',
                'thai_name' => 'นครนายก'
            ],
            [
                'country' => 'TH',
                'code' => 73,
                'en_name' => 'Nakhon Pathom',
                'thai_name' => 'นครปฐม'
            ],
            [
                'country' => 'TH',
                'code' => 48,
                'en_name' => 'Nakhon Phanom',
                'thai_name' => 'นครพนม'
            ],
            [
                'country' => 'TH',
                'code' => 30,
                'en_name' => 'Nakhon Ratchasima',
                'thai_name' => 'นครราชสีมา'
            ],
            [
                'country' => 'TH',
                'code' => 60,
                'en_name' => 'Nakhon Sawan',
                'thai_name' => 'นครสวรรค์'
            ],
            [
                'country' => 'TH',
                'code' => 80,
                'en_name' => 'Nakhon Si Thammarat',
                'thai_name' => 'นครศรีธรรมราช'
            ],
            [
                'country' => 'TH',
                'code' => 55,
                'en_name' => 'Nan',
                'thai_name' => 'น่าน'
            ],
            [
                'country' => 'TH',
                'code' => 96,
                'en_name' => 'Narathiwat',
                'thai_name' => 'นราธิวาส'
            ],
            [
                'country' => 'TH',
                'code' => 39,
                'en_name' => 'Nong Bua Lam Phu',
                'thai_name' => 'หนองบัวลำภู'
            ],
            [
                'country' => 'TH',
                'code' => 43,
                'en_name' => 'Nong Khai',
                'thai_name' => 'หนองคาย'
            ],
            [
                'country' => 'TH',
                'code' => 12,
                'en_name' => 'Nonthaburi',
                'thai_name' => 'นนทบุรี'
            ],
            [
                'country' => 'TH',
                'code' => 13,
                'en_name' => 'Pathum Thani',
                'thai_name' => 'ปทุมธานี'
            ],
            [
                'country' => 'TH',
                'code' => 94,
                'en_name' => 'Pattani',
                'thai_name' => 'ปัตตานี'
            ],
            [
                'country' => 'TH',
                'code' => 82,
                'en_name' => 'Phangnga',
                'thai_name' => 'พังงา'
            ],
            [
                'country' => 'TH',
                'code' => 93,
                'en_name' => 'Phatthalung',
                'thai_name' => 'พัทลุง'
            ],
            [
                'country' => 'TH',
                'code' => 56,
                'en_name' => 'Phayao',
                'thai_name' => 'พะเยา'
            ],
            [
                'country' => 'TH',
                'code' => 67,
                'en_name' => 'Phetchabun',
                'thai_name' => 'เพชรบูรณ์'
            ],
            [
                'country' => 'TH',
                'code' => 76,
                'en_name' => 'Phetchaburi',
                'thai_name' => 'เพชรบุรี'
            ],
            [
                'country' => 'TH',
                'code' => 66,
                'en_name' => 'Phichit',
                'thai_name' => 'พิจิตร'
            ],
            [
                'country' => 'TH',
                'code' => 65,
                'en_name' => 'Phitsanulok',
                'thai_name' => 'พิษณุโลก'
            ],
            [
                'country' => 'TH',
                'code' => 54,
                'en_name' => 'Phrae',
                'thai_name' => 'แพร่'
            ],
            [
                'country' => 'TH',
                'code' => 83,
                'en_name' => 'Phuket',
                'thai_name' => 'ภูเก็ต'
            ],
            [
                'country' => 'TH',
                'code' => 25,
                'en_name' => 'Prachin Buri',
                'thai_name' => 'ปราจีนบุรี'
            ],
            [
                'country' => 'TH',
                'code' => 77,
                'en_name' => 'Prachuap Khiri Khan',
                'thai_name' => 'ประจวบคีรีขันธ์'
            ],
            [
                'country' => 'TH',
                'code' => 85,
                'en_name' => 'Ranong',
                'thai_name' => 'ระนอง'
            ],
            [
                'country' => 'TH',
                'code' => 70,
                'en_name' => 'Ratchaburi',
                'thai_name' => 'ราชบุรี'
            ],
            [
                'country' => 'TH',
                'code' => 21,
                'en_name' => 'Rayong',
                'thai_name' => 'ระยอง'
            ],
            [
                'country' => 'TH',
                'code' => 45,
                'en_name' => 'Roi Et',
                'thai_name' => 'ร้อยเอ็ด'
            ],
            [
                'country' => 'TH',
                'code' => 27,
                'en_name' => 'Sa Kaeo',
                'thai_name' => 'สระแก้ว'
            ],
            [
                'country' => 'TH',
                'code' => 47,
                'en_name' => 'Sakon Nakhon',
                'thai_name' => 'สกลนคร'
            ],
            [
                'country' => 'TH',
                'code' => 11,
                'en_name' => 'Samut Prakan',
                'thai_name' => 'สมุทรปราการ'
            ],
            [
                'country' => 'TH',
                'code' => 74,
                'en_name' => 'Samut Sakhon',
                'thai_name' => 'สมุทรสาคร'
            ],
            [
                'country' => 'TH',
                'code' => 75,
                'en_name' => 'Samut Songkhram',
                'thai_name' => 'สมุทรสงคราม'
            ],
            [
                'country' => 'TH',
                'code' => 19,
                'en_name' => 'Saraburi',
                'thai_name' => 'สระบุรี'
            ],
            [
                'country' => 'TH',
                'code' => 91,
                'en_name' => 'Satun',
                'thai_name' => 'สตูล'
            ],
            [
                'country' => 'TH',
                'code' => 17,
                'en_name' => 'Sing Buri',
                'thai_name' => 'สิงห์บุรี'
            ],
            [
                'country' => 'TH',
                'code' => 33,
                'en_name' => 'Si Sa ket',
                'thai_name' => 'ศรีสะเกษ'
            ],
            [
                'country' => 'TH',
                'code' => 90,
                'en_name' => 'Songkhla',
                'thai_name' => 'สงขลา'
            ],
            [
                'country' => 'TH',
                'code' => 64,
                'en_name' => 'Sukhothai',
                'thai_name' => 'สุโขทัย'
            ],
            [
                'country' => 'TH',
                'code' => 72,
                'en_name' => 'Suphan Buri',
                'thai_name' => 'สุพรรณบุรี'
            ],
            [
                'country' => 'TH',
                'code' => 84,
                'en_name' => 'Surat Thani',
                'thai_name' => 'สุราษฎร์ธานี'
            ],
            [
                'country' => 'TH',
                'code' => 32,
                'en_name' => 'Surin',
                'thai_name' => 'สุรินทร์'
            ],
            [
                'country' => 'TH',
                'code' => 63,
                'en_name' => 'Tak',
                'thai_name' => 'ตาก'
            ],
            [
                'country' => 'TH',
                'code' => 92,
                'en_name' => 'Trang',
                'thai_name' => 'ตรัง'
            ],
            [
                'country' => 'TH',
                'code' => 23,
                'en_name' => 'Trat',
                'thai_name' => 'ตราด'
            ],
            [
                'country' => 'TH',
                'code' => 34,
                'en_name' => 'Ubon Ratchathani',
                'thai_name' => 'อุบลราชธานี'
            ],
            [
                'country' => 'TH',
                'code' => 41,
                'en_name' => 'Udon Thani',
                'thai_name' => 'อุดรธานี'
            ],
            [
                'country' => 'TH',
                'code' => 61,
                'en_name' => 'Uthai Thani',
                'thai_name' => 'อุทัยธานี'
            ],
            [
                'country' => 'TH',
                'code' => 53,
                'en_name' => 'Uttaradit',
                'thai_name' => 'อุตรดิตถ์'
            ],
            [
                'country' => 'TH',
                'code' => 95,
                'en_name' => 'Yala',
                'thai_name' => 'ยะลา'
            ],
            [
                'country' => 'TH',
                'code' => 35,
                'en_name' => 'Yasothon',
                'thai_name' => 'ยโสธร'
            ]
        ];
        foreach ($data as $value) {
            $bind = [
                "country_id" => "TH",
                "code" => "TH-" . $value["code"],
                "default_name" => $value["en_name"]
            ];
            $this->moduleDataSetup->getConnection()->insert(
                $this->moduleDataSetup->getTable('directory_country_region'),
                $bind
            );
            $regionId = $this->moduleDataSetup->getConnection()->lastInsertId(
                $this->moduleDataSetup->getTable('directory_country_region')
            );

            $bind = ['locale' => 'en_US', 'region_id' => $regionId, 'name' => $value["en_name"]];
            $this->moduleDataSetup->getConnection()->insert(
                $this->moduleDataSetup->getTable('directory_country_region_name'),
                $bind
            );

            $bind = ['locale' => 'th_TH', 'region_id' => $regionId, 'name' => $value["thai_name"]];
            $this->moduleDataSetup->getConnection()->insert(
                $this->moduleDataSetup->getTable('directory_country_region_name'),
                $bind
            );
        }

    }

    /**
     * {@inheritdoc}
     */
    public function getAliases()
    {
        return [];
    }
}
