<?php

namespace App\Models;

use Illuminate\Database\Eloquent\ModelNotFoundException;

class Article
{
    protected $fillable = ['id', 'title', 'body'];

    // 🔹 Khai báo các thuộc tính để IDE không báo lỗi
    public $id;
    public $title;
    public $body;

    private static $data = [
        1 => ['id' => 1, 'title' => 'Bài viết 1', 'body' => 'Nội dung bài viết 1'],
        2 => ['id' => 2, 'title' => 'Bài viết 2', 'body' => 'Nội dung bài viết 2'],
        3 => ['id' => 3, 'title' => 'Bài viết 3', 'body' => 'Nội dung bài viết 3'],
    ];

    public static function findOrFail($id)
    {
        if (!isset(self::$data[$id])) {
            throw (new ModelNotFoundException)->setModel(self::class, [$id]);
        }

        // Trả về một instance của chính Article
        return new self(self::$data[$id]);
    }

    // Thêm constructor để gán data
    public function __construct(array $attributes = [])
    {
        foreach ($attributes as $key => $value) {
            $this->{$key} = $value;
        }
    }
}
