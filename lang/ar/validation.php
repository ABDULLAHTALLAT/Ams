<?php

/**
 * رسائل التحقق بالعربي.
 *
 * @author Abdullah Tallat <tallata363@gmail.com>
 */
return [
    'accepted'   => 'لازم توافق على :attribute.',
    'array'      => ':attribute لازم يكون قائمة.',
    'before'     => ':attribute لازم يكون قبل :date.',
    'before_or_equal' => ':attribute لازم يكون قبل أو يساوي :date.',
    'between'    => [
        'numeric' => ':attribute لازم يكون بين :min و :max.',
        'string'  => ':attribute لازم يكون بين :min و :max حرف.',
    ],
    'boolean'    => ':attribute لازم يكون صح أو خطأ.',
    'confirmed'  => 'تأكيد :attribute غير مطابق.',
    'date'       => ':attribute مش تاريخ صحيح.',
    'date_format'=> ':attribute لازم يكون بصيغة :format.',
    'email'      => ':attribute لازم يكون بريد إلكتروني صحيح.',
    'image'      => ':attribute لازم يكون صورة.',
    'in'         => ':attribute المختار غير صحيح.',
    'integer'    => ':attribute لازم يكون رقم صحيح.',
    'max'        => [
        'numeric' => ':attribute لازم ما يزيدش عن :max.',
        'file'    => ':attribute لازم ما يزيدش عن :max كيلوبايت.',
        'string'  => ':attribute لازم ما يزيدش عن :max حرف.',
        'array'   => ':attribute لازم ما يزيدش عن :max عنصر.',
    ],
    'min'        => [
        'numeric' => ':attribute لازم يكون على الأقل :min.',
        'file'    => ':attribute لازم يكون على الأقل :min كيلوبايت.',
        'string'  => ':attribute لازم يكون على الأقل :min حروف.',
        'array'   => ':attribute لازم يحتوي على :min عناصر على الأقل.',
    ],
    'numeric'    => ':attribute لازم يكون رقم.',
    'required'   => 'حقل :attribute مطلوب.',
    'string'     => ':attribute لازم يكون نص.',
    'unique'     => ':attribute مستخدم قبل كده.',

    'custom' => [],

    'attributes' => [
        'name' => 'الاسم', 'email' => 'البريد الإلكتروني', 'password' => 'كلمة السر',
        'birth_date' => 'تاريخ الميلاد', 'phone' => 'الهاتف', 'parent_phone' => 'هاتف ولي الأمر',
        'sport' => 'الرياضة', 'level' => 'المستوى', 'status' => 'الحالة', 'date' => 'التاريخ',
        'measured_at' => 'تاريخ القياس', 'tested_at' => 'تاريخ الاختبار', 'played_at' => 'تاريخ المباراة',
        'evaluated_at' => 'تاريخ التقييم', 'title' => 'العنوان', 'rating' => 'التقييم',
        'minutes' => 'الدقائق', 'photo' => 'الصورة', 'package_total' => 'حصص الباقة',
        'check_in' => 'وقت الدخول', 'check_out' => 'وقت الخروج', 'weight' => 'الوزن', 'height' => 'الطول',
        'body_fat' => 'نسبة الدهون', 'muscle_mass' => 'الكتلة العضلية',
    ],
];
