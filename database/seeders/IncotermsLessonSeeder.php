<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\IncotermGroup;
use App\Models\Lesson;
use Illuminate\Database\Seeder;

class IncotermsLessonSeeder extends Seeder
{
    public function run(): void
    {
        $course = Course::firstOrCreate(
            ['slug' => 'thanh-toan-quoc-te'],
            ['title' => 'Thanh toán quốc tế', 'description' => 'Khóa học nghiệp vụ thanh toán quốc tế cho sinh viên KDQT.']
        );

        $lesson = Lesson::updateOrCreate(
            ['course_id' => $course->id, 'slug' => 'bang-incoterms-2020'],
            [
                'section_number' => '3.2',
                'title' => 'Bảng Incoterms 2020',
                'subtitle' => 'Hiểu rõ trách nhiệm của người mua và người bán trong giao dịch quốc tế theo Incoterms 2020 – chuẩn mực của Phòng Thương mại Quốc tế (ICC).',
                'order' => 2,
            ]
        );

        $group1 = IncotermGroup::updateOrCreate(
            ['lesson_id' => $lesson->id, 'name' => 'Nhóm 1: Vận tải đa phương thức'],
            ['color' => 'green', 'order' => 1]
        );
        $group1->rows()->delete();
        $group1->rows()->createMany([
            ['code' => 'EXW', 'name' => 'Ex Works', 'meaning' => 'Giao hàng tại xưởng người bán', 'order' => 1],
            ['code' => 'FCA', 'name' => 'Free Carrier', 'meaning' => 'Giao cho người chuyên chở', 'order' => 2],
            ['code' => 'CPT', 'name' => 'Carriage Paid To', 'meaning' => 'Cước phí trả đến', 'order' => 3],
            ['code' => 'CIP', 'name' => 'Carriage and Insurance Paid To', 'meaning' => 'Cước phí và bảo hiểm trả đến', 'order' => 4],
            ['code' => 'DAP', 'name' => 'Delivered At Place', 'meaning' => 'Giao hàng tại địa điểm đến', 'order' => 5],
            ['code' => 'DPU', 'name' => 'Delivered at Place Unloaded', 'meaning' => 'Giao hàng tại địa điểm đến, đã dỡ hàng', 'order' => 6],
            ['code' => 'DDP', 'name' => 'Delivered Duty Paid', 'meaning' => 'Giao hàng đã nộp thuế', 'order' => 7],
        ]);

        $group2 = IncotermGroup::updateOrCreate(
            ['lesson_id' => $lesson->id, 'name' => 'Nhóm 2: Chỉ áp dụng cho vận tải biển và thủy nội địa'],
            ['color' => 'blue', 'order' => 2]
        );
        $group2->rows()->delete();
        $group2->rows()->createMany([
            ['code' => 'FAS', 'name' => 'Free Alongside Ship', 'meaning' => 'Giao hàng dọc mạn tàu', 'order' => 1],
            ['code' => 'FOB', 'name' => 'Free On Board', 'meaning' => 'Giao hàng lên tàu', 'order' => 2],
            ['code' => 'CFR', 'name' => 'Cost and Freight', 'meaning' => 'Cước phí và hàng hóa đến cảng đích', 'order' => 3],
            ['code' => 'CIF', 'name' => 'Cost Insurance and Freight', 'meaning' => 'Cước phí, bảo hiểm và hàng hóa đến cảng đích', 'order' => 4],
        ]);

        $lesson->quizQuestions()->delete();
        $question = $lesson->quizQuestions()->create([
            'prompt' => 'Điều kiện Incoterms nào sau đây áp dụng cho vận tải đa phương thức và giao hàng tại cửa khẩu người bán?',
            'order' => 1,
        ]);
        $question->options()->createMany([
            ['label' => 'A', 'text' => 'FOB', 'is_correct' => false, 'order' => 1],
            ['label' => 'B', 'text' => 'EXW', 'is_correct' => true, 'order' => 2],
            ['label' => 'C', 'text' => 'CIF', 'is_correct' => false, 'order' => 3],
            ['label' => 'D', 'text' => 'FAS', 'is_correct' => false, 'order' => 4],
        ]);

        $lesson->references()->delete();
        $lesson->references()->createMany([
            ['title' => 'Incoterms 2020 – International Chamber of Commerce (ICC)', 'order' => 1],
            ['title' => 'UCP 600 – Uniform Customs and Practice for Documentary Credits', 'order' => 2],
            ['title' => 'ISBP 821 – ICC Basic Rules for Bank-to-Bank Reimbursement', 'order' => 3],
        ]);
    }
}
