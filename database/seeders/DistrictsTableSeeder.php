<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DistrictsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $districts = [
            [
                'state_code' => 36,
                'name' => 'Adilabad'
            ],

            [
                'state_code' => 9,
                'name' => 'Agra'
            ],

            [
                'state_code' => 27,
                'name' => 'Ahmed Nagar'
            ],

            [
                'state_code' => 24,
                'name' => 'Ahmedabad'
            ],

            [
                'state_code' => 15,
                'name' => 'Aizawl'
            ],

            [
                'state_code' => 8,
                'name' => 'Ajmer'
            ],

            [
                'state_code' => 27,
                'name' => 'Akola'
            ],

            [
                'state_code' => 32,
                'name' => 'Alappuzha'
            ],

            [
                'state_code' => 9,
                'name' => 'Aligarh'
            ],

            [
                'state_code' => 23,
                'name' => 'Alirajpur'
            ],


            [
                'state_code' => 9,
                'name' => 'Allahabad'
            ],


            [
                'state_code' => 5,
                'name' => 'Almora'
            ],


            [
                'state_code' => 8,
                'name' => 'Alwar'
            ],


            [
                'state_code' => 6,
                'name' => 'Ambala'
            ],


            [
                'state_code' => 9,
                'name' => 'Ambedkar Nagar'
            ],


            [
                'state_code' => 27,
                'name' => 'Amravati'
            ],


            [
                'state_code' => 24,
                'name' => 'Amreli'
            ],


            [
                'state_code' => 3,
                'name' => 'Amritsar'
            ],


            [
                'state_code' => 24,
                'name' => 'Anand'
            ],


            [
                'state_code' => 28,
                'name' => 'Ananthapur'
            ],


            [
                'state_code' => 1,
                'name' => 'Ananthnag'
            ],


            [
                'state_code' => 21,
                'name' => 'Angul'
            ],


            [
                'state_code' => 23,
                'name' => 'Anuppur'
            ],


            [
                'state_code' => 10,
                'name' => 'Araria'
            ],


            [
                'state_code' => 33,
                'name' => 'Ariyalur'
            ],


            [
                'state_code' => 10,
                'name' => 'Arwal'
            ],


            [
                'state_code' => 23,
                'name' => 'Ashok Nagar'
            ],


            [
                'state_code' => 9,
                'name' => 'Auraiya'
            ],


            [
                'state_code' => 27,
                'name' => 'Aurangabad'
            ],


            [
                'state_code' => 10,
                'name' => 'Aurangabad[BH],'
            ],


            [
                'state_code' => 9,
                'name' => 'Azamgarh'
            ],


            [
                'state_code' => 29,
                'name' => 'Bagalkot'
            ],


            [
                'state_code' => 5,
                'name' => 'Bageshwar'
            ],


            [
                'state_code' => 9,
                'name' => 'Bagpat'
            ],


            [
                'state_code' => 9,
                'name' => 'Bahraich'
            ],


            [
                'state_code' => 23,
                'name' => 'Balaghat'
            ],


            [
                'state_code' => 21,
                'name' => 'Balangir'
            ],


            [
                'state_code' => 21,
                'name' => 'Baleswar'
            ],


            [
                'state_code' => 9,
                'name' => 'Ballia'
            ],


            [
                'state_code' => 9,
                'name' => 'Balrampur'
            ],


            [
                'state_code' => 24,
                'name' => 'Banaskantha'
            ],


            [
                'state_code' => 9,
                'name' => 'Banda'
            ],


            [
                'state_code' => 1,
                'name' => 'Bandipur'
            ],


            [
                'state_code' => 29,
                'name' => 'Bangalore'
            ],


            [
                'state_code' => 29,
                'name' => 'Bangalore Rural'
            ],


            [
                'state_code' => 10,
                'name' => 'Banka'
            ],


            [
                'state_code' => 19,
                'name' => 'Bankura'
            ],


            [
                'state_code' => 8,
                'name' => 'Banswara'
            ],


            [
                'state_code' => 9,
                'name' => 'Barabanki'
            ],


            [
                'state_code' => 1,
                'name' => 'Baramulla'
            ],


            [
                'state_code' => 8,
                'name' => 'Baran'
            ],


            [
                'state_code' => 19,
                'name' => 'Bardhaman'
            ],


            [
                'state_code' => 9,
                'name' => 'Bareilly'
            ],


            [
                'state_code' => 21,
                'name' => 'Bargarh'
            ],


            [
                'state_code' => 8,
                'name' => 'Barmer'
            ],


            [
                'state_code' => 3,
                'name' => 'Barnala'
            ],


            [
                'state_code' => 18,
                'name' => 'Barpeta'
            ],


            [
                'state_code' => 23,
                'name' => 'Barwani'
            ],


            [
                'state_code' => 4,
                'name' => 'Bastar'
            ],


            [
                'state_code' => 9,
                'name' => 'Basti'
            ],


            [
                'state_code' => 3,
                'name' => 'Bathinda'
            ],


            [
                'state_code' => 27,
                'name' => 'Beed'
            ],


            [
                'state_code' => 10,
                'name' => 'Begusarai'
            ],


            [
                'state_code' => 29,
                'name' => 'Belgaum'
            ],


            [
                'state_code' => 29,
                'name' => 'Bellary'
            ],


            [
                'state_code' => 23,
                'name' => 'Betul'
            ],


            [
                'state_code' => 21,
                'name' => 'Bhadrak'
            ],


            [
                'state_code' => 10,
                'name' => 'Bhagalpur'
            ],


            [
                'state_code' => 27,
                'name' => 'Bhandara'
            ],


            [
                'state_code' => 8,
                'name' => 'Bharatpur'
            ],


            [
                'state_code' => 24,
                'name' => 'Bharuch'
            ],


            [
                'state_code' => 24,
                'name' => 'Bhavnagar'
            ],


            [
                'state_code' => 8,
                'name' => 'Bhilwara'
            ],


            [
                'state_code' => 23,
                'name' => 'Bhind'
            ],


            [
                'state_code' => 6,
                'name' => 'Bhiwani'
            ],


            [
                'state_code' => 10,
                'name' => 'Bhojpur'
            ],


            [
                'state_code' => 23,
                'name' => 'Bhopal'
            ],


            [
                'state_code' => 29,
                'name' => 'Bidar'
            ],


            [
                'state_code' => 4,
                'name' => 'Bijapur[CGH],'
            ],


            [
                'state_code' => 29,
                'name' => 'Bijapur[KAR],'
            ],


            [
                'state_code' => 9,
                'name' => 'Bijnor'
            ],


            [
                'state_code' => 8,
                'name' => 'Bikaner'
            ],


            [
                'state_code' => 2,
                'name' => 'Bilaspur [HP],'
            ],


            [
                'state_code' => 4,
                'name' => 'Bilaspur[CGH],'
            ],


            [
                'state_code' => 19,
                'name' => 'Birbhum'
            ],


            [
                'state_code' => 19,
                'name' => 'Bishnupur'
            ],


            [
                'state_code' => 20,
                'name' => 'Bokaro'
            ],


            [
                'state_code' => 18,
                'name' => 'Bongaigaon'
            ],


            [
                'state_code' => 21,
                'name' => 'Boudh'
            ],


            [
                'state_code' => 9,
                'name' => 'Budaun'
            ],


            [
                'state_code' => 1,
                'name' => 'Budgam'
            ],


            [
                'state_code' => 9,
                'name' => 'Bulandshahr'
            ],


            [
                'state_code' => 27,
                'name' => 'Buldhana'
            ],


            [
                'state_code' => 8,
                'name' => 'Bundi'
            ],


            [
                'state_code' => 23,
                'name' => 'Burhanpur'
            ],


            [
                'state_code' => 10,
                'name' => 'Buxar'
            ],


            [
                'state_code' => 18,
                'name' => 'Cachar'
            ],


            [
                'state_code' => 7,
                'name' => 'Central Delhi'
            ],


            [
                'state_code' => 2,
                'name' => 'Chamba'
            ],


            [
                'state_code' => 5,
                'name' => 'Chamoli'
            ],


            [
                'state_code' => 5,
                'name' => 'Champawat'
            ],


            [
                'state_code' => 15,
                'name' => 'Champhai'
            ],


            [
                'state_code' => 29,
                'name' => 'Chamrajnagar'
            ],


            [
                'state_code' => 9,
                'name' => 'Chandauli'
            ],


            [
                'state_code' => 19,
                'name' => 'Chandel'
            ],


            [
                'state_code' => 22,
                'name' => 'Chandigarh'
            ],


            [
                'state_code' => 27,
                'name' => 'Chandrapur'
            ],


            [
                'state_code' => 12,
                'name' => 'Changlang'
            ],


            [
                'state_code' => 20,
                'name' => 'Chatra'
            ],


            [
                'state_code' => 33,
                'name' => 'Chennai'
            ],


            [
                'state_code' => 23,
                'name' => 'Chhatarpur'
            ],


            [
                'state_code' => 23,
                'name' => 'Chhindwara'
            ],


            [
                'state_code' => 29,
                'name' => 'Chickmagalur'
            ],


            [
                'state_code' => 29,
                'name' => 'Chikkaballapur'
            ],


            [
                'state_code' => 29,
                'name' => 'Chitradurga'
            ],


            [
                'state_code' => 9,
                'name' => 'Chitrakoot'
            ],


            [
                'state_code' => 28,
                'name' => 'Chittoor'
            ],


            [
                'state_code' => 8,
                'name' => 'Chittorgarh'
            ],


            [
                'state_code' => 19,
                'name' => 'Churachandpur'
            ],


            [
                'state_code' => 8,
                'name' => 'Churu'
            ],


            [
                'state_code' => 33,
                'name' => 'Coimbatore'
            ],


            [
                'state_code' => 19,
                'name' => 'Cooch Behar'
            ],


            [
                'state_code' => 33,
                'name' => 'Cuddalore'
            ],


            [
                'state_code' => 28,
                'name' => 'Cuddapah'
            ],


            [
                'state_code' => 21,
                'name' => 'Cuttack'
            ],


            [
                'state_code' => 26,
                'name' => 'Dadra & Nagar Haveli'
            ],


            [
                'state_code' => 24,
                'name' => 'Dahod'
            ],


            [
                'state_code' => 29,
                'name' => 'Dakshina Kannada'
            ],


            // [
            //     'state_code' => 2,
            //     'name' => 'Daman'
            // ],


            [
                'state_code' => 23,
                'name' => 'Damoh'
            ],


            [
                'state_code' => 4,
                'name' => 'Dantewada'
            ],


            [
                'state_code' => 10,
                'name' => 'Darbhanga'
            ],


            [
                'state_code' => 19,
                'name' => 'Darjiling'
            ],


            [
                'state_code' => 18,
                'name' => 'Darrang'
            ],


            [
                'state_code' => 23,
                'name' => 'Datia'
            ],


            [
                'state_code' => 8,
                'name' => 'Dausa'
            ],


            [
                'state_code' => 29,
                'name' => 'Davangere'
            ],


            [
                'state_code' => 21,
                'name' => 'Debagarh'
            ],


            [
                'state_code' => 5,
                'name' => 'Dehradun'
            ],


            [
                'state_code' => 20,
                'name' => 'Deoghar'
            ],


            [
                'state_code' => 9,
                'name' => 'Deoria'
            ],


            [
                'state_code' => 23,
                'name' => 'Dewas'
            ],


            [
                'state_code' => 16,
                'name' => 'Dhalai'
            ],


            [
                'state_code' => 4,
                'name' => 'Dhamtari'
            ],


            [
                'state_code' => 20,
                'name' => 'Dhanbad'
            ],


            [
                'state_code' => 23,
                'name' => 'Dhar'
            ],


            [
                'state_code' => 33,
                'name' => 'Dharmapuri'
            ],


            [
                'state_code' => 29,
                'name' => 'Dharwad'
            ],


            [
                'state_code' => 18,
                'name' => 'Dhemaji'
            ],


            [
                'state_code' => 21,
                'name' => 'Dhenkanal'
            ],


            [
                'state_code' => 8,
                'name' => 'Dholpur'
            ],


            [
                'state_code' => 18,
                'name' => 'Dhubri'
            ],


            [
                'state_code' => 27,
                'name' => 'Dhule'
            ],


            [
                'state_code' => 12,
                'name' => 'Dibang Valley'
            ],


            [
                'state_code' => 18,
                'name' => 'Dibrugarh'
            ],


            [
                'state_code' => 13,
                'name' => 'Dimapur'
            ],


            [
                'state_code' => 33,
                'name' => 'Dindigul'
            ],


            [
                'state_code' => 23,
                'name' => 'Dindori'
            ],


            // [
            //     'state_code' => 2,
            //     'name' => 'Diu'
            // ],


            [
                'state_code' => 1,
                'name' => 'Doda'
            ],


            [
                'state_code' => 20,
                'name' => 'Dumka'
            ],


            [
                'state_code' => 8,
                'name' => 'Dungarpur'
            ],


            [
                'state_code' => 4,
                'name' => 'Durg'
            ],


            [
                'state_code' => 10,
                'name' => 'East Champaran'
            ],


            [
                'state_code' => 7,
                'name' => 'East Delhi'
            ],


            [
                'state_code' => 17,
                'name' => 'East Garo Hills'
            ],


            [
                'state_code' => 28,
                'name' => 'East Godavari'
            ],


            [
                'state_code' => 12,
                'name' => 'East Kameng'
            ],


            [
                'state_code' => 17,
                'name' => 'East Khasi Hills'
            ],


            [
                'state_code' => 19,
                'name' => 'East Midnapore'
            ],


            [
                'state_code' => 23,
                'name' => 'East Nimar'
            ],


            [
                'state_code' => 12,
                'name' => 'East Siang'
            ],


            [
                'state_code' => 11,
                'name' => 'East Sikkim'
            ],


            [
                'state_code' => 20,
                'name' => 'East Singhbhum'
            ],


            [
                'state_code' => 32,
                'name' => 'Ernakulam'
            ],


            [
                'state_code' => 33,
                'name' => 'Erode'
            ],


            [
                'state_code' => 9,
                'name' => 'Etah'
            ],


            [
                'state_code' => 9,
                'name' => 'Etawah'
            ],


            [
                'state_code' => 9,
                'name' => 'Faizabad'
            ],


            [
                'state_code' => 6,
                'name' => 'Faridabad'
            ],


            [
                'state_code' => 3,
                'name' => 'Faridkot'
            ],


            [
                'state_code' => 9,
                'name' => 'Farrukhabad'
            ],


            [
                'state_code' => 6,
                'name' => 'Fatehabad'
            ],


            [
                'state_code' => 3,
                'name' => 'Fatehgarh Sahib'
            ],


            [
                'state_code' => 9,
                'name' => 'Fatehpur'
            ],


            [
                'state_code' => 3,
                'name' => 'Fazilka'
            ],


            [
                'state_code' => 9,
                'name' => 'Firozabad'
            ],


            [
                'state_code' => 3,
                'name' => 'Firozpur'
            ],


            [
                'state_code' => 29,
                'name' => 'Gadag'
            ],


            [
                'state_code' => 27,
                'name' => 'Gadchiroli'
            ],


            [
                'state_code' => 21,
                'name' => 'Gajapati'
            ],


            [
                'state_code' => 24,
                'name' => 'Gandhi Nagar'
            ],


            [
                'state_code' => 8,
                'name' => 'Ganganagar'
            ],


            [
                'state_code' => 21,
                'name' => 'Ganjam'
            ],


            [
                'state_code' => 20,
                'name' => 'Garhwa'
            ],


            [
                'state_code' => 4,
                'name' => 'Gariaband'
            ],


            [
                'state_code' => 9,
                'name' => 'Gautam Buddha Nagar'
            ],


            [
                'state_code' => 10,
                'name' => 'Gaya'
            ],


            [
                'state_code' => 9,
                'name' => 'Ghaziabad'
            ],


            [
                'state_code' => 9,
                'name' => 'Ghazipur'
            ],


            [
                'state_code' => 20,
                'name' => 'Giridh'
            ],


            [
                'state_code' => 18,
                'name' => 'Goalpara'
            ],


            [
                'state_code' => 20,
                'name' => 'Godda'
            ],


            [
                'state_code' => 18,
                'name' => 'Golaghat'
            ],


            [
                'state_code' => 9,
                'name' => 'Gonda'
            ],


            [
                'state_code' => 27,
                'name' => 'Gondia'
            ],


            [
                'state_code' => 10,
                'name' => 'Gopalganj'
            ],


            [
                'state_code' => 9,
                'name' => 'Gorakhpur'
            ],


            [
                'state_code' => 29,
                'name' => 'Gulbarga'
            ],


            [
                'state_code' => 20,
                'name' => 'Gumla'
            ],


            [
                'state_code' => 23,
                'name' => 'Guna'
            ],


            [
                'state_code' => 28,
                'name' => 'Guntur'
            ],


            [
                'state_code' => 3,
                'name' => 'Gurdaspur'
            ],


            [
                'state_code' => 6,
                'name' => 'Gurgaon'
            ],


            [
                'state_code' => 23,
                'name' => 'Gwalior'
            ],


            [
                'state_code' => 18,
                'name' => 'Hailakandi'
            ],


            [
                'state_code' => 9,
                'name' => 'Hamirpur'
            ],


            [
                'state_code' => 2,
                'name' => 'Hamirpur[HP],'
            ],


            [
                'state_code' => 8,
                'name' => 'Hanumangarh'
            ],


            [
                'state_code' => 23,
                'name' => 'Harda'
            ],


            [
                'state_code' => 9,
                'name' => 'Hardoi'
            ],


            [
                'state_code' => 5,
                'name' => 'Haridwar'
            ],


            [
                'state_code' => 29,
                'name' => 'Hassan'
            ],


            [
                'state_code' => 9,
                'name' => 'Hathras'
            ],


            [
                'state_code' => 29,
                'name' => 'Haveri'
            ],


            [
                'state_code' => 20,
                'name' => 'Hazaribag'
            ],


            [
                'state_code' => 27,
                'name' => 'Hingoli'
            ],


            [
                'state_code' => 6,
                'name' => 'Hisar'
            ],


            [
                'state_code' => 19,
                'name' => 'Hooghly'
            ],


            [
                'state_code' => 23,
                'name' => 'Hoshangabad'
            ],


            [
                'state_code' => 3,
                'name' => 'Hoshiarpur'
            ],


            [
                'state_code' => 19,
                'name' => 'Howrah'
            ],


            [
                'state_code' => 36,
                'name' => 'Hyderabad'
            ],


            [
                'state_code' => 32,
                'name' => 'Idukki'
            ],


            [
                'state_code' => 19,
                'name' => 'Imphal East'
            ],


            [
                'state_code' => 19,
                'name' => 'Imphal West'
            ],


            [
                'state_code' => 23,
                'name' => 'Indore'
            ],


            [
                'state_code' => 23,
                'name' => 'Jabalpur'
            ],


            [
                'state_code' => 21,
                'name' => 'Jagatsinghapur'
            ],


            [
                'state_code' => 17,
                'name' => 'Jaintia Hills'
            ],


            [
                'state_code' => 8,
                'name' => 'Jaipur'
            ],


            [
                'state_code' => 8,
                'name' => 'Jaisalmer'
            ],


            [
                'state_code' => 21,
                'name' => 'Jajapur'
            ],


            [
                'state_code' => 3,
                'name' => 'Jalandhar'
            ],


            [
                'state_code' => 9,
                'name' => 'Jalaun'
            ],


            [
                'state_code' => 27,
                'name' => 'Jalgaon'
            ],


            [
                'state_code' => 27,
                'name' => 'Jalna'
            ],


            [
                'state_code' => 8,
                'name' => 'Jalor'
            ],


            [
                'state_code' => 19,
                'name' => 'Jalpaiguri'
            ],


            [
                'state_code' => 1,
                'name' => 'Jammu'
            ],


            [
                'state_code' => 24,
                'name' => 'Jamnagar'
            ],


            [
                'state_code' => 20,
                'name' => 'Jamtara'
            ],


            [
                'state_code' => 10,
                'name' => 'Jamui'
            ],


            [
                'state_code' => 4,
                'name' => 'Janjgir-champa'
            ],


            [
                'state_code' => 4,
                'name' => 'Jashpur'
            ],


            [
                'state_code' => 9,
                'name' => 'Jaunpur'
            ],


            [
                'state_code' => 10,
                'name' => 'Jehanabad'
            ],


            [
                'state_code' => 23,
                'name' => 'Jhabua'
            ],


            [
                'state_code' => 6,
                'name' => 'Jhajjar'
            ],


            [
                'state_code' => 8,
                'name' => 'Jhalawar'
            ],


            [
                'state_code' => 9,
                'name' => 'Jhansi'
            ],


            [
                'state_code' => 21,
                'name' => 'Jharsuguda'
            ],


            [
                'state_code' => 8,
                'name' => 'Jhujhunu'
            ],


            [
                'state_code' => 6,
                'name' => 'Jind'
            ],


            [
                'state_code' => 8,
                'name' => 'Jodhpur'
            ],


            [
                'state_code' => 18,
                'name' => 'Jorhat'
            ],


            [
                'state_code' => 24,
                'name' => 'Junagadh'
            ],


            [
                'state_code' => 9,
                'name' => 'Jyotiba Phule Nagar'
            ],


            [
                'state_code' => 36,
                'name' => 'K.V.Rangareddy'
            ],


            [
                'state_code' => 24,
                'name' => 'Kachchh'
            ],


            [
                'state_code' => 10,
                'name' => 'Kaimur [Bhabua],'
            ],


            [
                'state_code' => 6,
                'name' => 'Kaithal'
            ],


            [
                'state_code' => 21,
                'name' => 'Kalahandi'
            ],


            [
                'state_code' => 18,
                'name' => 'Kamrup'
            ],


            [
                'state_code' => 33,
                'name' => 'Kanchipuram'
            ],


            [
                'state_code' => 21,
                'name' => 'Kandhamal'
            ],


            [
                'state_code' => 2,
                'name' => 'Kangra'
            ],


            [
                'state_code' => 4,
                'name' => 'Kanker'
            ],


            [
                'state_code' => 9,
                'name' => 'Kannauj'
            ],


            [
                'state_code' => 32,
                'name' => 'Kannur'
            ],


            [
                'state_code' => 9,
                'name' => 'Kanpur Dehat'
            ],


            [
                'state_code' => 9,
                'name' => 'Kanpur Nagar'
            ],


            [
                'state_code' => 33,
                'name' => 'Kanyakumari'
            ],


            [
                'state_code' => 3,
                'name' => 'Kapurthala'
            ],


            [
                'state_code' => 34,
                'name' => 'Karaikal'
            ],


            [
                'state_code' => 8,
                'name' => 'Karauli'
            ],


            [
                'state_code' => 18,
                'name' => 'Karbi Anglong'
            ],


            [
                'state_code' => 1,
                'name' => 'Kargil'
            ],


            [
                'state_code' => 36,
                'name' => 'Karim Nagar'
            ],


            [
                'state_code' => 18,
                'name' => 'Karimganj'
            ],


            [
                'state_code' => 6,
                'name' => 'Karnal'
            ],


            [
                'state_code' => 33,
                'name' => 'Karur'
            ],


            [
                'state_code' => 32,
                'name' => 'Kasargod'
            ],


            [
                'state_code' => 1,
                'name' => 'Kathua'
            ],


            [
                'state_code' => 10,
                'name' => 'Katihar'
            ],


            [
                'state_code' => 23,
                'name' => 'Katni'
            ],


            [
                'state_code' => 9,
                'name' => 'Kaushambi'
            ],


            [
                'state_code' => 4,
                'name' => 'Kawardha'
            ],


            [
                'state_code' => 21,
                'name' => 'Kendrapara'
            ],


            [
                'state_code' => 21,
                'name' => 'Kendujhar'
            ],


            [
                'state_code' => 10,
                'name' => 'Khagaria'
            ],


            [
                'state_code' => 36,
                'name' => 'Khammam'
            ],


            [
                'state_code' => 23,
                'name' => 'Khandwa'
            ],


            [
                'state_code' => 23,
                'name' => 'Khargone'
            ],


            [
                'state_code' => 24,
                'name' => 'Kheda'
            ],


            [
                'state_code' => 9,
                'name' => 'Kheri'
            ],


            [
                'state_code' => 21,
                'name' => 'Khorda'
            ],


            [
                'state_code' => 20,
                'name' => 'Khunti'
            ],


            [
                'state_code' => 2,
                'name' => 'Kinnaur'
            ],


            [
                'state_code' => 13,
                'name' => 'Kiphire'
            ],


            [
                'state_code' => 10,
                'name' => 'Kishanganj'
            ],


            [
                'state_code' => 29,
                'name' => 'Kodagu'
            ],


            [
                'state_code' => 20,
                'name' => 'Koderma'
            ],


            [
                'state_code' => 13,
                'name' => 'Kohima'
            ],


            [
                'state_code' => 18,
                'name' => 'Kokrajhar'
            ],


            [
                'state_code' => 29,
                'name' => 'Kolar'
            ],


            [
                'state_code' => 15,
                'name' => 'Kolasib'
            ],


            [
                'state_code' => 27,
                'name' => 'Kolhapur'
            ],


            [
                'state_code' => 19,
                'name' => 'Kolkata'
            ],


            [
                'state_code' => 32,
                'name' => 'Kollam'
            ],


            [
                'state_code' => 29,
                'name' => 'Koppal'
            ],


            [
                'state_code' => 21,
                'name' => 'Koraput'
            ],


            [
                'state_code' => 4,
                'name' => 'Korba'
            ],


            [
                'state_code' => 4,
                'name' => 'Koriya'
            ],


            [
                'state_code' => 8,
                'name' => 'Kota'
            ],


            [
                'state_code' => 32,
                'name' => 'Kottayam'
            ],


            [
                'state_code' => 32,
                'name' => 'Kozhikode'
            ],


            [
                'state_code' => 28,
                'name' => 'Krishna'
            ],


            [
                'state_code' => 33,
                'name' => 'Krishnagiri'
            ],


            [
                'state_code' => 1,
                'name' => 'Kulgam'
            ],


            [
                'state_code' => 2,
                'name' => 'Kullu'
            ],


            [
                'state_code' => 1,
                'name' => 'Kupwara'
            ],


            [
                'state_code' => 28,
                'name' => 'Kurnool'
            ],


            [
                'state_code' => 6,
                'name' => 'Kurukshetra'
            ],


            [
                'state_code' => 12,
                'name' => 'Kurung Kumey'
            ],


            [
                'state_code' => 9,
                'name' => 'Kushinagar'
            ],


            [
                'state_code' => 2,
                'name' => 'Lahul & Spiti'
            ],


            [
                'state_code' => 18,
                'name' => 'Lakhimpur'
            ],


            [
                'state_code' => 10,
                'name' => 'Lakhisarai'
            ],


            [
               'state_code' => 31,
                'name' => 'Lakshadweep'
            ],


            [
                'state_code' => 9,
                'name' => 'Lalitpur'
            ],


            [
                'state_code' => 20,
                'name' => 'Latehar'
            ],


            [
                'state_code' => 27,
                'name' => 'Latur'
            ],


            [
                'state_code' => 15,
                'name' => 'Lawngtlai'
            ],


            [
                'state_code' => 1,
                'name' => 'Leh'
            ],


            [
                'state_code' => 20,
                'name' => 'Lohardaga'
            ],


            [
                'state_code' => 12,
                'name' => 'Lohit'
            ],


            [
                'state_code' => 13,
                'name' => 'Longleng'
            ],


            [
                'state_code' => 12,
                'name' => 'Lower Dibang Valley'
            ],


            [
                'state_code' => 12,
                'name' => 'Lower Subansiri'
            ],


            [
                'state_code' => 9,
                'name' => 'Lucknow'
            ],


            [
                'state_code' => 3,
                'name' => 'Ludhiana'
            ],


            [
                'state_code' => 15,
                'name' => 'Lunglei'
            ],


            [
                'state_code' => 10,
                'name' => 'Madhepura'
            ],


            [
                'state_code' => 10,
                'name' => 'Madhubani'
            ],


            [
                'state_code' => 33,
                'name' => 'Madurai'
            ],


            [
                'state_code' => 36,
                'name' => 'Mahabub Nagar'
            ],


            [
                'state_code' => 9,
                'name' => 'Maharajganj'
            ],


            [
                'state_code' => 4,
                'name' => 'Mahasamund'
            ],


            [
                'state_code' => 34,
                'name' => 'Mahe'
            ],


            [
                'state_code' => 6,
                'name' => 'Mahendragarh'
            ],


            [
                'state_code' => 24,
                'name' => 'Mahesana'
            ],


            [
                'state_code' => 9,
                'name' => 'Mahoba'
            ],


            [
                'state_code' => 9,
                'name' => 'Mainpuri'
            ],


            [
                'state_code' => 32,
                'name' => 'Malappuram'
            ],


            [
                'state_code' => 19,
                'name' => 'Malda'
            ],


            [
                'state_code' => 21,
                'name' => 'Malkangiri'
            ],


            [
                'state_code' => 15,
                'name' => 'Mammit'
            ],


            [
                'state_code' => 2,
                'name' => 'Mandi'
            ],


            [
                'state_code' => 23,
                'name' => 'Mandla'
            ],


            [
                'state_code' => 23,
                'name' => 'Mandsaur'
            ],


            [
                'state_code' => 29,
                'name' => 'Mandya'
            ],


            [
                'state_code' => 3,
                'name' => 'Mansa'
            ],


            [
                'state_code' => 18,
                'name' => 'Marigaon'
            ],


            [
                'state_code' => 9,
                'name' => 'Mathura'
            ],


            [
                'state_code' => 9,
                'name' => 'Mau'
            ],


            [
                'state_code' => 21,
                'name' => 'Mayurbhanj'
            ],


            [
                'state_code' => 36,
                'name' => 'Medak'
            ],


            [
                'state_code' => 19,
                'name' => 'Medinipur'
            ],


            [
                'state_code' => 9,
                'name' => 'Meerut'
            ],


            [
                'state_code' => 9,
                'name' => 'Mirzapur'
            ],


            [
                'state_code' => 3,
                'name' => 'Moga'
            ],


            [
                'state_code' => 3,
                'name' => 'Mohali'
            ],


            [
                'state_code' => 13,
                'name' => 'Mokokchung'
            ],


            [
                'state_code' => 13,
                'name' => 'Mon'
            ],


            [
                'state_code' => 9,
                'name' => 'Moradabad'
            ],


            [
                'state_code' => 23,
                'name' => 'Morena'
            ],


            [
                'state_code' => 3,
                'name' => 'Muktsar'
            ],


            [
                'state_code' => 27,
                'name' => 'Mumbai'
            ],


            [
                'state_code' => 10,
                'name' => 'Munger'
            ],


            [
                'state_code' => 19,
                'name' => 'Murshidabad'
            ],


            [
                'state_code' => 9,
                'name' => 'Muzaffarnagar'
            ],


            [
                'state_code' => 10,
                'name' => 'Muzaffarpur'
            ],


            [
                'state_code' => 29,
                'name' => 'Mysore'
            ],


            [
                'state_code' => 21,
                'name' => 'Nabarangapur'
            ],


            [
                'state_code' => 19,
                'name' => 'Nadia'
            ],


            [
                'state_code' => 18,
                'name' => 'Nagaon'
            ],


            [
                'state_code' => 33,
                'name' => 'Nagapattinam'
            ],


            [
                'state_code' => 8,
                'name' => 'Nagaur'
            ],


            [
                'state_code' => 27,
                'name' => 'Nagpur'
            ],


            [
                'state_code' => 5,
                'name' => 'Nainital'
            ],


            [
                'state_code' => 10,
                'name' => 'Nalanda'
            ],


            [
                'state_code' => 18,
                'name' => 'Nalbari'
            ],


            [
                'state_code' => 36,
                'name' => 'Nalgonda'
            ],


            [
                'state_code' => 33,
                'name' => 'Namakkal'
            ],


            [
                'state_code' => 27,
                'name' => 'Nanded'
            ],


            [
                'state_code' => 27,
                'name' => 'Nandurbar'
            ],


            [
                'state_code' => 4,
                'name' => 'Narayanpur'
            ],


            [
                'state_code' => 24,
                'name' => 'Narmada'
            ],


            [
                'state_code' => 23,
                'name' => 'Narsinghpur'
            ],


            [
                'state_code' => 27,
                'name' => 'Nashik'
            ],


            [
                'state_code' => 24,
                'name' => 'Navsari'
            ],


            [
                'state_code' => 10,
                'name' => 'Nawada'
            ],


            [
                'state_code' => 3,
                'name' => 'Nawanshahr'
            ],


            [
                'state_code' => 21,
                'name' => 'Nayagarh'
            ],


            [
                'state_code' => 23,
                'name' => 'Neemuch'
            ],


            [
                'state_code' => 28,
                'name' => 'Nellore'
            ],


            [
                'state_code' => 7,
                'name' => 'New Delhi'
            ],


            [
                'state_code' => 35,
                'name' => 'Nicobar'
            ],


            [
                'state_code' => 33,
                'name' => 'Nilgiris'
            ],


            [
                'state_code' => 36,
                'name' => 'Nizamabad'
            ],


            [
                'state_code' => 19,
                'name' => 'North 24 Parganas'
            ],


            [
                'state_code' => 35,
                'name' => 'North And Middle Andaman'
            ],


            [
                'state_code' => 18,
                'name' => 'North Cachar Hills'
            ],


            [
                'state_code' => 7,
                'name' => 'North Delhi'
            ],


            [
                'state_code' => 19,
                'name' => 'North Dinajpur'
            ],


            [
                'state_code' => 7,
                'name' => 'North East Delhi'
            ],


            [
                'state_code' => 30,
                'name' => 'North Goa'
            ],


            [
                'state_code' => 11,
                'name' => 'North Sikkim'
            ],


            [
                'state_code' => 16,
                'name' => 'North Tripura'
            ],


            [
                'state_code' => 7,
                'name' => 'North West Delhi'
            ],


            [
                'state_code' => 21,
                'name' => 'Nuapada'
            ],


            [
                'state_code' => 27,
                'name' => 'Osmanabad'
            ],


            [
                'state_code' => 20,
                'name' => 'Pakur'
            ],


            [
                'state_code' => 32,
                'name' => 'Palakkad'
            ],


            [
                'state_code' => 20,
                'name' => 'Palamau'
            ],


            [
                'state_code' => 8,
                'name' => 'Pali'
            ],


            [
                'state_code' => 24,
                'name' => 'Panch Mahals'
            ],


            [
                'state_code' => 6,
                'name' => 'Panchkula'
            ],


            [
                'state_code' => 6,
                'name' => 'Panipat'
            ],


            [
                'state_code' => 23,
                'name' => 'Panna'
            ],


            [
                'state_code' => 12,
                'name' => 'Papum Pare'
            ],


            [
                'state_code' => 27,
                'name' => 'Parbhani'
            ],


            [
                'state_code' => 24,
                'name' => 'Patan'
            ],


            [
                'state_code' => 32,
                'name' => 'Pathanamthitta'
            ],


            [
                'state_code' => 3,
                'name' => 'Pathankot'
            ],


            [
                'state_code' => 3,
                'name' => 'Patiala'
            ],


            [
                'state_code' => 10,
                'name' => 'Patna'
            ],


            [
                'state_code' => 5,
                'name' => 'Pauri Garhwal'
            ],


            [
                'state_code' => 33,
                'name' => 'Perambalur'
            ],


            [
                'state_code' => 13,
                'name' => 'Peren'
            ],


            [
                'state_code' => 13,
                'name' => 'Phek'
            ],


            [
                'state_code' => 9,
                'name' => 'Pilibhit'
            ],


            [
                'state_code' => 5,
                'name' => 'Pithoragarh'
            ],


            [
                'state_code' => 34,
                'name' => 'Pondicherry'
            ],


            [
                'state_code' => 1,
                'name' => 'Poonch'
            ],


            [
                'state_code' => 24,
                'name' => 'Porbandar'
            ],


            [
                'state_code' => 28,
                'name' => 'Prakasam'
            ],


            [
                'state_code' => 9,
                'name' => 'Pratapgarh'
            ],


            [
                'state_code' => 33,
                'name' => 'Pudukkottai'
            ],


            [
                'state_code' => 1,
                'name' => 'Pulwama'
            ],


            [
                'state_code' => 27,
                'name' => 'Pune'
            ],


            [
                'state_code' => 21,
                'name' => 'Puri'
            ],


            [
                'state_code' => 10,
                'name' => 'Purnia'
            ],


            [
                'state_code' => 19,
                'name' => 'Puruliya'
            ],


            [
                'state_code' => 9,
                'name' => 'Raebareli'
            ],


            [
                'state_code' => 29,
                'name' => 'Raichur'
            ],


            [
                'state_code' => 4,
                'name' => 'Raigarh'
            ],


            [
                'state_code' => 27,
                'name' => 'Raigarh[MH],'
            ],


            [
                'state_code' => 4,
                'name' => 'Raipur'
            ],


            [
                'state_code' => 23,
                'name' => 'Raisen'
            ],


            [
                'state_code' => 1,
                'name' => 'Rajauri'
            ],


            [
                'state_code' => 23,
                'name' => 'Rajgarh'
            ],


            [
                'state_code' => 24,
                'name' => 'Rajkot'
            ],


            [
                'state_code' => 4,
                'name' => 'Rajnandgaon'
            ],


            [
                'state_code' => 8,
                'name' => 'Rajsamand'
            ],


            [
                'state_code' => 29,
                'name' => 'Ramanagar'
            ],


            [
                'state_code' => 33,
                'name' => 'Ramanathapuram'
            ],


            [
                'state_code' => 20,
                'name' => 'Ramgarh'
            ],


            [
                'state_code' => 9,
                'name' => 'Rampur'
            ],


            [
                'state_code' => 20,
                'name' => 'Ranchi'
            ],


            [
                'state_code' => 23,
                'name' => 'Ratlam'
            ],


            [
                'state_code' => 27,
                'name' => 'Ratnagiri'
            ],


            [
                'state_code' => 21,
                'name' => 'Rayagada'
            ],


            [
                'state_code' => 1,
                'name' => 'Reasi'
            ],


            [
                'state_code' => 23,
                'name' => 'Rewa'
            ],


            [
                'state_code' => 6,
                'name' => 'Rewari'
            ],


            [
                'state_code' => 17,
                'name' => 'Ri Bhoi'
            ],


            [
                'state_code' => 6,
                'name' => 'Rohtak'
            ],


            [
                'state_code' => 10,
                'name' => 'Rohtas'
            ],


            [
                'state_code' => 3,
                'name' => 'Ropar'
            ],


            [
                'state_code' => 5,
                'name' => 'Rudraprayag'
            ],


            [
                'state_code' => 3,
                'name' => 'Rupnagar'
            ],


            [
                'state_code' => 24,
                'name' => 'Sabarkantha'
            ],


            [
                'state_code' => 23,
                'name' => 'Sagar'
            ],


            [
                'state_code' => 9,
                'name' => 'Saharanpur'
            ],


            [
                'state_code' => 10,
                'name' => 'Saharsa'
            ],


            [
                'state_code' => 20,
                'name' => 'Sahibganj'
            ],


            [
                'state_code' => 15,
                'name' => 'Saiha'
            ],


            [
                'state_code' => 33,
                'name' => 'Salem'
            ],


            [
                'state_code' => 10,
                'name' => 'Samastipur'
            ],


            [
                'state_code' => 21,
                'name' => 'Sambalpur'
            ],


            [
                'state_code' => 27,
                'name' => 'Sangli'
            ],


            [
                'state_code' => 3,
                'name' => 'Sangrur'
            ],


            [
                'state_code' => 9,
                'name' => 'Sant Kabir Nagar'
            ],


            [
                'state_code' => 9,
                'name' => 'Sant Ravidas Nagar'
            ],


            [
                'state_code' => 10,
                'name' => 'Saran'
            ],


            [
                'state_code' => 27,
                'name' => 'Satara'
            ],


            [
                'state_code' => 23,
                'name' => 'Satna'
            ],


            [
                'state_code' => 8,
                'name' => 'Sawai Madhopur'
            ],


            [
                'state_code' => 23,
                'name' => 'Sehore'
            ],


            [
                'state_code' => 19,
                'name' => 'Senapati'
            ],


            [
                'state_code' => 23,
                'name' => 'Seoni'
            ],


            [
                'state_code' => 20,
                'name' => 'Seraikela-kharsawan'
            ],


            [
                'state_code' => 15,
                'name' => 'Serchhip'
            ],


            [
                'state_code' => 23,
                'name' => 'Shahdol'
            ],


            [
                'state_code' => 9,
                'name' => 'Shahjahanpur'
            ],


            [
                'state_code' => 23,
                'name' => 'Shajapur'
            ],


            [
                'state_code' => 10,
                'name' => 'Sheikhpura'
            ],


            [
                'state_code' => 10,
                'name' => 'Sheohar'
            ],


            [
                'state_code' => 23,
                'name' => 'Sheopur'
            ],


            [
                'state_code' => 2,
                'name' => 'Shimla'
            ],


            [
                'state_code' => 29,
                'name' => 'Shimoga'
            ],


            [
                'state_code' => 23,
                'name' => 'Shivpuri'
            ],


            [
                'state_code' => 1,
                'name' => 'Shopian'
            ],


            [
                'state_code' => 9,
                'name' => 'Shrawasti'
            ],


            [
                'state_code' => 18,
                'name' => 'Sibsagar'
            ],


            [
                'state_code' => 9,
                'name' => 'Siddharthnagar'
            ],


            [
                'state_code' => 23,
                'name' => 'Sidhi'
            ],


            [
                'state_code' => 8,
                'name' => 'Sikar'
            ],


            [
                'state_code' => 20,
                'name' => 'Simdega'
            ],


            [
                'state_code' => 27,
                'name' => 'Sindhudurg'
            ],


            [
                'state_code' => 23,
                'name' => 'Singrauli'
            ],


            [
                'state_code' => 2,
                'name' => 'Sirmaur'
            ],


            [
                'state_code' => 8,
                'name' => 'Sirohi'
            ],


            [
                'state_code' => 6,
                'name' => 'Sirsa'
            ],


            [
                'state_code' => 10,
                'name' => 'Sitamarhi'
            ],


            [
                'state_code' => 9,
                'name' => 'Sitapur'
            ],


            [
                'state_code' => 33,
                'name' => 'Sivaganga'
            ],


            [
                'state_code' => 10,
                'name' => 'Siwan'
            ],


            [
                'state_code' => 2,
                'name' => 'Solan'
            ],


            [
                'state_code' => 27,
                'name' => 'Solapur'
            ],


            [
                'state_code' => 21,
                'name' => 'Sonapur'
            ],


            [
                'state_code' => 9,
                'name' => 'Sonbhadra'
            ],


            [
                'state_code' => 6,
                'name' => 'Sonipat'
            ],


            [
                'state_code' => 18,
                'name' => 'Sonitpur'
            ],


            [
                'state_code' => 19,
                'name' => 'South 24 Parganas'
            ],


            [
                'state_code' => 35,
                'name' => 'South Andaman'
            ],


            [
                'state_code' => 7,
                'name' => 'South Delhi'
            ],


            [
                'state_code' => 19,
                'name' => 'South Dinajpur'
            ],


            [
                'state_code' => 17,
                'name' => 'South Garo Hills'
            ],


            [
                'state_code' => 30,
                'name' => 'South Goa'
            ],


            [
                'state_code' => 11,
                'name' => 'South Sikkim'
            ],


            [
                'state_code' => 16,
                'name' => 'South Tripura'
            ],


            [
                'state_code' => 7,
                'name' => 'South West Delhi'
            ],


            [
                'state_code' => 28,
                'name' => 'Srikakulam'
            ],


            [
                'state_code' => 1,
                'name' => 'Srinagar'
            ],


            [
                'state_code' => 9,
                'name' => 'Sultanpur'
            ],


            [
                'state_code' => 21,
                'name' => 'Sundergarh'
            ],


            [
                'state_code' => 10,
                'name' => 'Supaul'
            ],


            [
                'state_code' => 24,
                'name' => 'Surat'
            ],


            [
                'state_code' => 24,
                'name' => 'Surendra Nagar'
            ],


            [
                'state_code' => 4,
                'name' => 'Surguja'
            ],


            [
                'state_code' => 19,
                'name' => 'Tamenglong'
            ],


            [
                'state_code' => 24,
                'name' => 'Tapi'
            ],


            [
                'state_code' => 3,
                'name' => 'Tarn Taran'
            ],


            [
                'state_code' => 12,
                'name' => 'Tawang'
            ],


            [
                'state_code' => 5,
                'name' => 'Tehri Garhwal'
            ],


            [
                'state_code' => 27,
                'name' => 'Thane'
            ],


            [
                'state_code' => 33,
                'name' => 'Thanjavur'
            ],


            [
                'state_code' => 24,
                'name' => 'The Dangs'
            ],


            [
                'state_code' => 33,
                'name' => 'Theni'
            ],


            [
                'state_code' => 32,
                'name' => 'Thiruvananthapuram'
            ],


            [
                'state_code' => 19,
                'name' => 'Thoubal'
            ],


            [
                'state_code' => 32,
                'name' => 'Thrissur'
            ],


            [
                'state_code' => 23,
                'name' => 'Tikamgarh'
            ],


            [
                'state_code' => 18,
                'name' => 'Tinsukia'
            ],


            [
                'state_code' => 12,
                'name' => 'Tirap'
            ],


            [
                'state_code' => 33,
                'name' => 'Tiruchirappalli'
            ],


            [
                'state_code' => 33,
                'name' => 'Tirunelveli'
            ],


            [
                'state_code' => 33,
                'name' => 'Tiruvallur'
            ],


            [
                'state_code' => 33,
                'name' => 'Tiruvannamalai'
            ],


            [
                'state_code' => 33,
                'name' => 'Tiruvarur'
            ],


            [
                'state_code' => 8,
                'name' => 'Tonk'
            ],


            [
                'state_code' => 13,
                'name' => 'Tuensang'
            ],


            [
                'state_code' => 29,
                'name' => 'Tumkur'
            ],


            [
                'state_code' => 33,
                'name' => 'Tuticorin'
            ],


            [
                'state_code' => 8,
                'name' => 'Udaipur'
            ],


            [
                'state_code' => 5,
                'name' => 'Udham Singh Nagar'
            ],


            [
                'state_code' => 1,
                'name' => 'Udhampur'
            ],


            [
                'state_code' => 29,
                'name' => 'Udupi'
            ],


            [
                'state_code' => 23,
                'name' => 'Ujjain'
            ],


            [
                'state_code' => 19,
                'name' => 'Ukhrul'
            ],


            [
                'state_code' => 23,
                'name' => 'Umaria'
            ],


            [
                'state_code' => 2,
                'name' => 'Una'
            ],


            [
                'state_code' => 9,
                'name' => 'Unnao'
            ],


            [
                'state_code' => 12,
                'name' => 'Upper Siang'
            ],


            [
                'state_code' => 12,
                'name' => 'Upper Subansiri'
            ],


            [
                'state_code' => 29,
                'name' => 'Uttara Kannada'
            ],


            [
                'state_code' => 5,
                'name' => 'Uttarkashi'
            ],


            [
                'state_code' => 24,
                'name' => 'Vadodara'
            ],


            [
                'state_code' => 10,
                'name' => 'Vaishali'
            ],


            [
                'state_code' => 24,
                'name' => 'Valsad'
            ],


            [
                'state_code' => 9,
                'name' => 'Varanasi'
            ],


            [
                'state_code' => 33,
                'name' => 'Vellore'
            ],


            [
                'state_code' => 23,
                'name' => 'Vidisha'
            ],


            [
                'state_code' => 33,
                'name' => 'Villupuram'
            ],


            [
                'state_code' => 33,
                'name' => 'Virudhunagar'
            ],


            [
                'state_code' => 28,
                'name' => 'Visakhapatnam'
            ],


            [
                'state_code' => 28,
                'name' => 'Vizianagaram'
            ],


            [
                'state_code' => 36,
                'name' => 'Warangal'
            ],


            [
                'state_code' => 27,
                'name' => 'Wardha'
            ],


            [
                'state_code' => 27,
                'name' => 'Washim'
            ],


            [
                'state_code' => 32,
                'name' => 'Wayanad'
            ],


            [
                'state_code' => 10,
                'name' => 'West Champaran'
            ],


            [
                'state_code' => 7,
                'name' => 'West Delhi'
            ],


            [
                'state_code' => 17,
                'name' => 'West Garo Hills'
            ],


            [
                'state_code' => 28,
                'name' => 'West Godavari'
            ],


            [
                'state_code' => 12,
                'name' => 'West Kameng'
            ],


            [
                'state_code' => 17,
                'name' => 'West Khasi Hills'
            ],


            [
                'state_code' => 19,
                'name' => 'West Midnapore'
            ],


            [
                'state_code' => 23,
                'name' => 'West Nimar'
            ],


            [
                'state_code' => 12,
                'name' => 'West Siang'
            ],


            [
                'state_code' => 11,
                'name' => 'West Sikkim'
            ],


            [
                'state_code' => 20,
                'name' => 'West Singhbhum'
            ],


            [
                'state_code' => 16,
                'name' => 'West Tripura'
            ],


            [
                'state_code' => 13,
                'name' => 'Wokha'
            ],


            [
                'state_code' => 29,
                'name' => 'Yadgir'
            ],


            [
                'state_code' => 6,
                'name' => 'Yamuna Nagar'
            ],


            [
                'state_code' => 27,
                'name' => 'Yavatmal'
            ],


            [
                'state_code' => 13,
                'name' => 'Zunhebotto'
            ]

        ];
        DB::table('districts')->insert($districts);
    }
}
