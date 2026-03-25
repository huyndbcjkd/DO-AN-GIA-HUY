<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run()
    {
        $products = [
        // ...existing code...
            // Văn học (Category 1)
            [
                'category_id' => 1,
                'name' => 'Những người khốn khổ',
                'slug' => 'nhung-nguoi-khon-kho',
                'description' => 'Bộ tiểu thuyết kinh điển của Victor Hugo về cuộc sống của những người bị xã hội ruồng bỏ.',
                'price' => 150000,
                'discount_price' => 120000,
                'quantity' => 50,
                'author' => 'Victor Hugo',
                'publisher' => 'NXB Văn học',
                'publication_date' => '2020-01-15',
                'pages' => 542,
                'language' => 'Tiếng Việt',
                'is_bestseller' => true,
                'is_featured' => true,
            ],
            [
                'category_id' => 1,
                'name' => '1984',
                'slug' => '1984',
                'description' => 'Tiểu thuyết phê phán chế độ toàn trị của George Orwell.',
                'price' => 120000,
                'discount_price' => 99000,
                'quantity' => 45,
                'author' => 'George Orwell',
                'publisher' => 'NXB Sách Thời Đại',
                'publication_date' => '2019-06-10',
                'pages' => 328,
                'language' => 'Tiếng Việt',
                'is_bestseller' => true,
                'is_featured' => true,
            ],
            [
                'category_id' => 1,
                'name' => 'Tôi là ai?',
                'slug' => 'toi-la-ai',
                'description' => 'Hành trình tự khám phá của một con người.',
                'price' => 95000,
                'discount_price' => null,
                'quantity' => 30,
                'author' => 'Nguyễn Nhật Ánh',
                'publisher' => 'NXB Trẻ',
                'publication_date' => '2021-03-20',
                'pages' => 256,
                'language' => 'Tiếng Việt',
                'is_bestseller' => false,
                'is_featured' => true,
            ],
            // Khoa học (Category 2)
            [
                'category_id' => 2,
                'name' => 'Vũ trụ trong hạt cát',
                'slug' => 'vu-tru-trong-hat-cat',
                'description' => 'Những điều thú vị về vũ trụ và thiên văn học.',
                'price' => 180000,
                'discount_price' => 144000,
                'quantity' => 25,
                'author' => 'Carl Sagan',
                'publisher' => 'NXB Khoa học',
                'publication_date' => '2020-09-05',
                'pages' => 384,
                'language' => 'Tiếng Việt',
                'is_bestseller' => true,
                'is_featured' => true,
            ],
            [
                'category_id' => 2,
                'name' => 'Sự tiến hóa của loài người',
                'slug' => 'su-tien-hoa-cua-loai-nguoi',
                'description' => 'Cuốn sách về lịch sử tiến hóa của loài người.',
                'price' => 165000,
                'discount_price' => null,
                'quantity' => 35,
                'author' => 'Richard Dawkins',
                'publisher' => 'NXB Khoa học',
                'publication_date' => '2019-11-12',
                'pages' => 456,
                'language' => 'Tiếng Việt',
                'is_bestseller' => false,
                'is_featured' => false,
            ],
            // Kỹ thuật (Category 3)
            [
                'category_id' => 3,
                'name' => 'Học lập trình Python',
                'slug' => 'hoc-lap-trinh-python',
                'description' => 'Hướng dẫn toàn diện để học lập trình Python từ cơ bản.',
                'price' => 250000,
                'discount_price' => 200000,
                'quantity' => 60,
                'author' => 'Mark Lutz',
                'publisher' => 'NXB Công nghệ',
                'publication_date' => '2021-01-10',
                'pages' => 728,
                'language' => 'Tiếng Việt',
                'is_bestseller' => true,
                'is_featured' => true,
            ],
            [
                'category_id' => 3,
                'name' => 'Web Development với JavaScript',
                'slug' => 'web-development-javascript',
                'description' => 'Phát triển web hiện đại với JavaScript.',
                'price' => 280000,
                'discount_price' => 224000,
                'quantity' => 40,
                'author' => 'Kyle Simpson',
                'publisher' => 'NXB IT',
                'publication_date' => '2020-07-22',
                'pages' => 592,
                'language' => 'Tiếng Việt',
                'is_bestseller' => false,
                'is_featured' => true,
            ],
            // Kinh tế (Category 4)
            [
                'category_id' => 4,
                'name' => 'Cha giàu cha nghèo',
                'slug' => 'cha-giau-cha-ngheo',
                'description' => 'Bài học quản lý tài chính cá nhân từ hai hình mẫu của tác giả.',
                'price' => 140000,
                'discount_price' => 112000,
                'quantity' => 70,
                'author' => 'Robert Kiyosaki',
                'publisher' => 'NXB Tài chính',
                'publication_date' => '2018-05-15',
                'pages' => 380,
                'language' => 'Tiếng Việt',
                'is_bestseller' => true,
                'is_featured' => true,
            ],
            [
                'category_id' => 4,
                'name' => 'Tư duy nhanh và chậm',
                'slug' => 'tu-duy-nhanh-va-cham',
                'description' => 'Khám phá hai hệ thống suy nghĩ trong não của con người.',
                'price' => 175000,
                'discount_price' => null,
                'quantity' => 50,
                'author' => 'Daniel Kahneman',
                'publisher' => 'NXB Nhân Trí',
                'publication_date' => '2019-02-20',
                'pages' => 464,
                'language' => 'Tiếng Việt',
                'is_bestseller' => false,
                'is_featured' => false,
            ],
            // Lịch sử (Category 5)
            [
                'category_id' => 5,
                'name' => 'Lịch sử Việt Nam qua những cuộc chiến',
                'slug' => 'lich-su-vietnam-qua-nhung-cuoc-chien',
                'description' => 'Tìm hiểu lịch sử Việt Nam thông qua các cuộc chiến quan trọng.',
                'price' => 195000,
                'discount_price' => 156000,
                'quantity' => 55,
                'author' => 'Trần Quốc Vượng',
                'publisher' => 'NXB Lịch Sử',
                'publication_date' => '2020-03-10',
                'pages' => 520,
                'language' => 'Tiếng Việt',
                'is_bestseller' => true,
                'is_featured' => true,
            ],
            // Tâm lý (Category 6)
            [
                'category_id' => 6,
                'name' => 'Sức mạnh của thói quen',
                'slug' => 'suc-manh-cua-thoi-quen',
                'description' => 'Cách thay đổi cuộc đời thông qua việc xây dựng thói quen tốt.',
                'price' => 155000,
                'discount_price' => 124000,
                'quantity' => 65,
                'author' => 'Charles Duhigg',
                'publisher' => 'NXB Tâm Lý',
                'publication_date' => '2019-08-12',
                'pages' => 416,
                'language' => 'Tiếng Việt',
                'is_bestseller' => true,
                'is_featured' => true,
            ],
        ];

        // Danh sách file ảnh trong public/storage/products
        $imageFiles = [
            'nhung-nguoi-khon-kho' => '8936066693691.webp',
            'cha-giau-cha-ngheo' => '109_cha-giau-cha-ngheo.jpg',
            'chi-pheo' => 'cp.webp',
            'pride-and-prejudice' => 'pp.webp',
            'atomic-habits' => 'ah.jpeg',
            'suc-manh-cua-thoi-quen' => 'dclg.webp',
            'hoc-lap-trinh-python' => 'stlnh.jpg',
            'lich-su-vietnam-qua-nhung-cuoc-chien' => 'tdnvc.jpg',
            // ...bổ sung thêm nếu có file ảnh phù hợp...
        ];

        foreach ($products as &$product) {
            $slug = $product['slug'];
            if (isset($imageFiles[$slug])) {
                $product['image'] = 'storage/products/' . $imageFiles[$slug];
            } else {
                // Tìm file ảnh có tên gần giống slug
                foreach ($imageFiles as $key => $file) {
                    if (strpos($slug, $key) !== false || strpos($key, $slug) !== false) {
                        $product['image'] = 'storage/products/' . $file;
                        break;
                    }
                }
            }
        }
        unset($product);

        // Lọc trùng slug trong mảng $products
        // Cập nhật mô tả mới cho từng sản phẩm theo slug
        $descriptions = [
            'nhung-nguoi-khon-kho' => 'Một kiệt tác văn học kinh điển tái hiện xã hội Pháp thế kỷ 19 đầy bất công và phân hóa giai cấp. Câu chuyện xoay quanh Jean Valjean – một người tù khổ sai tìm cách làm lại cuộc đời, từ đó mở ra hành trình đấu tranh giữa thiện và ác, giữa luật pháp và lòng nhân đạo. Tác phẩm không chỉ khắc họa số phận con người mà còn phản ánh sâu sắc các vấn đề xã hội như nghèo đói, bất công và đạo đức. Với hệ thống nhân vật phong phú và cốt truyện đan xen, cuốn sách mang lại giá trị nhân văn sâu sắc và để lại nhiều suy ngẫm cho người đọc.',
            'toi-la-ai' => 'Cuốn sách hướng người đọc đến hành trình khám phá bản thân và tìm kiếm ý nghĩa cuộc sống. Nội dung đặt ra những câu hỏi cốt lõi về danh tính, mục tiêu và giá trị cá nhân, từ đó giúp người đọc hiểu rõ hơn về chính mình. Thông qua các câu chuyện và bài học thực tế, sách giúp bạn nhận diện điểm mạnh, điểm yếu, cũng như cách vượt qua khủng hoảng tâm lý. Đây là lựa chọn phù hợp cho những ai đang muốn phát triển bản thân và định hướng tương lai.',
            'su-tien-hoa-cua-loai-nguoi' => 'Cuốn sách cung cấp cái nhìn tổng quan về lịch sử phát triển của loài người từ thời nguyên thủy đến hiện đại. Nội dung phân tích các bước tiến hóa quan trọng, từ sự hình thành ngôn ngữ đến sự phát triển của xã hội và công nghệ. Bên cạnh đó, sách còn đề cập đến những vấn đề lớn như trí tuệ nhân tạo, đạo đức và tương lai của nhân loại, giúp người đọc hiểu rõ hơn vị trí của con người trong thế giới.',
            'hoc-lap-trinh-python' => 'Một cuốn sách nhập môn lập trình Python với nội dung dễ hiểu và thực tiễn. Sách hướng dẫn từ những kiến thức cơ bản như biến, điều kiện, vòng lặp đến các ứng dụng nâng cao như xây dựng chương trình và xử lý dữ liệu. Ngoài lý thuyết, sách còn cung cấp nhiều bài tập và dự án thực tế, giúp người học rèn luyện kỹ năng và áp dụng ngay vào công việc. Đây là tài liệu phù hợp cho sinh viên và người mới bắt đầu học lập trình.',
            'web-development-javascript' => 'Cuốn sách cung cấp kiến thức nền tảng và nâng cao về phát triển web bằng JavaScript. Nội dung bao gồm cách xây dựng giao diện động, xử lý sự kiện và tương tác với người dùng. Sách còn hướng dẫn cách tối ưu hiệu năng và tổ chức mã nguồn hiệu quả, giúp người học phát triển kỹ năng lập trình web một cách chuyên nghiệp.',
            'cha-giau-cha-ngheo' => 'Một trong những cuốn sách tài chính cá nhân nổi tiếng nhất, giúp thay đổi tư duy về tiền bạc và đầu tư. Tác giả sử dụng hai hình tượng “cha giàu” và “cha nghèo” để minh họa sự khác biệt trong cách suy nghĩ về tài chính. Cuốn sách nhấn mạnh tầm quan trọng của việc đầu tư, tạo thu nhập thụ động và hiểu rõ cách vận hành của tiền bạc trong xã hội hiện đại.',
            'tu-duy-nhanh-va-cham' => 'Cuốn sách phân tích cách con người suy nghĩ và đưa ra quyết định thông qua hai hệ thống tư duy: nhanh và chậm. Tác giả chỉ ra nhiều sai lầm trong nhận thức và cách chúng ảnh hưởng đến hành vi hàng ngày. Nội dung giúp người đọc cải thiện khả năng tư duy, ra quyết định chính xác hơn trong công việc và cuộc sống.',
            'lich-su-vietnam-qua-nhung-cuoc-chien' => 'Cuốn sách tổng hợp các cuộc chiến quan trọng trong lịch sử Việt Nam, từ thời cổ đại đến hiện đại. Nội dung không chỉ trình bày diễn biến mà còn phân tích chiến lược, tinh thần dân tộc và ý nghĩa lịch sử. Đây là tài liệu giúp người đọc hiểu rõ hơn về quá trình bảo vệ và xây dựng đất nước.',
            'tam-ly-hoc-toi-pham' => 'Cuốn sách phân tích sâu về hành vi và tâm lý của tội phạm dưới góc nhìn khoa học. Nội dung giúp người đọc hiểu rõ nguyên nhân dẫn đến hành vi phạm tội và cách xã hội có thể phòng ngừa. Ngoài ra, sách còn đề cập đến các phương pháp điều tra và phân tích tâm lý hiện đại.',
            'atomic-habits' => 'Cuốn sách tập trung vào việc xây dựng thói quen nhỏ nhưng mang lại hiệu quả lớn. Nội dung hướng dẫn cách thay đổi hành vi thông qua những bước đơn giản và dễ thực hiện. Đây là cuốn sách phù hợp cho những ai muốn cải thiện bản thân một cách bền vững.',
            'pride-and-prejudice' => 'Một tác phẩm văn học kinh điển kể về tình yêu và những định kiến trong xã hội Anh thế kỷ 19. Câu chuyện không chỉ lãng mạn mà còn phản ánh sâu sắc về tầng lớp xã hội và vai trò của phụ nữ, mang lại nhiều giá trị nhân văn.',
            'chi-pheo' => 'Tác phẩm phản ánh bi kịch của người nông dân bị tha hóa trong xã hội phong kiến. Nhân vật Chí Phèo là biểu tượng cho số phận con người bị xã hội chối bỏ, đồng thời đặt ra câu hỏi về khả năng hoàn lương và giá trị con người.',
            'vu-tru-trong-mat-toi' => 'Cuốn sách giúp người đọc tiếp cận các kiến thức cơ bản về vũ trụ một cách dễ hiểu. Nội dung bao gồm các hiện tượng thiên văn, hệ mặt trời và những bí ẩn của không gian.',
            'vu-tru-trong-vo-hat-de' => 'Cuốn sách giải thích các lý thuyết vật lý phức tạp bằng ngôn ngữ đơn giản. Nội dung giúp người đọc hiểu rõ hơn về cấu trúc vũ trụ, hố đen và không-thời gian.',
            'day-con-lam-giau' => 'Bộ sách giúp người đọc xây dựng tư duy tài chính và đầu tư. Nội dung tập trung vào việc quản lý tiền bạc, tạo thu nhập thụ động và đạt tự do tài chính.',
        ];

        $uniqueProducts = [];
        $usedSlugs = [];
        foreach ($products as $product) {
            if (!in_array($product['slug'], $usedSlugs)) {
                // Nếu có mô tả mới thì cập nhật
                if (isset($descriptions[$product['slug']])) {
                    $product['description'] = $descriptions[$product['slug']];
                }
                $uniqueProducts[] = $product;
                $usedSlugs[] = $product['slug'];
            }
        }

        foreach ($uniqueProducts as $product) {
            // Giới hạn giá và giá giảm tối đa 6 chữ số
            if (isset($product['price'])) {
                $product['price'] = min($product['price'], 999999);
            }
            if (isset($product['discount_price']) && $product['discount_price'] !== null) {
                $product['discount_price'] = min($product['discount_price'], 999999);
            }
            Product::create($product);
        }
    }
}
