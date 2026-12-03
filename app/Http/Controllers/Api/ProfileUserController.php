<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\MediaUrl;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use OpenApi\Attributes as OA;

class ProfileUserController extends Controller
{
    #[OA\Get(
        path: '/api/profile-user',
        summary: 'عرض بيانات الملف الشخصي للمستخدم الحالي (Get User Profile)',
        description: 'Return the authenticated user profile containing photo, name, email, phone, city, and country. Requires a valid Sanctum Bearer token.',
        security: [['bearerAuth' => []]],
        tags: ['profile_user'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Authenticated user profile',
                content: new OA\JsonContent(
                    example: [
                        'status' => 'success',
                        'data' => [
                            'id' => 2,
                            'photo' => 'http://localhost/storage/users/photos/avatar.jpg',
                            'name' => 'أحمد علي',
                            'email' => 'ahmed.erp@gmail.com',
                            'phone' => '01012345678',
                            'city' => 'القاهرة',
                            'country' => 'مصر',
                            'email_verified_at' => '2026-11-28T13:32:00+00:00',
                            'created_at' => '2026-11-28T13:30:00+00:00',
                            'updated_at' => '2026-12-03T10:30:00+00:00',
                        ],
                    ]
                )
            ),
            new OA\Response(
                response: 401,
                description: 'Missing or invalid Sanctum Bearer token',
                content: new OA\JsonContent(example: ['message' => 'Unauthenticated.'])
            ),
        ]
    )]
    public function show(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        return response()->json([
            'status' => 'success',
            'data' => $user->toProfileArray(),
        ]);
    }

    #[OA\Post(
        path: '/api/profile-user',
        summary: 'تحديث بيانات الملف الشخصي للمستخدم (Update User Profile)',
        description: 'Update the authenticated user profile fields (photo, name, email, phone, city, country). Supports multipart/form-data (for uploading a photo file) as well as application/json (for updating text fields or clearing photo with null). Also accepts PUT/PATCH requests.',
        security: [['bearerAuth' => []]],
        tags: ['profile_user'],
        requestBody: new OA\RequestBody(
            required: false,
            content: [
                new OA\MediaType(
                    mediaType: 'multipart/form-data',
                    schema: new OA\Schema(
                        type: 'object',
                        properties: [
                            new OA\Property(property: 'photo', type: 'string', format: 'binary', nullable: true, description: 'Profile photo image (jpg, jpeg, png, webp, max 2MB)'),
                            new OA\Property(property: 'name', type: 'string', minLength: 2, maxLength: 255, example: 'أحمد علي'),
                            new OA\Property(property: 'email', type: 'string', format: 'email', maxLength: 255, example: 'ahmed.erp@gmail.com'),
                            new OA\Property(property: 'phone', type: 'string', nullable: true, minLength: 6, maxLength: 50, example: '01012345678'),
                            new OA\Property(property: 'city', type: 'string', nullable: true, maxLength: 120, example: 'القاهرة'),
                            new OA\Property(property: 'country', type: 'string', nullable: true, maxLength: 120, example: 'مصر'),
                        ]
                    )
                ),
                new OA\MediaType(
                    mediaType: 'application/json',
                    schema: new OA\Schema(
                        type: 'object',
                        properties: [
                            new OA\Property(property: 'photo', type: 'string', nullable: true, description: 'Pass null to remove current photo', example: null),
                            new OA\Property(property: 'name', type: 'string', minLength: 2, maxLength: 255, example: 'أحمد علي'),
                            new OA\Property(property: 'email', type: 'string', format: 'email', maxLength: 255, example: 'ahmed.erp@gmail.com'),
                            new OA\Property(property: 'phone', type: 'string', nullable: true, minLength: 6, maxLength: 50, example: '01012345678'),
                            new OA\Property(property: 'city', type: 'string', nullable: true, maxLength: 120, example: 'القاهرة'),
                            new OA\Property(property: 'country', type: 'string', nullable: true, maxLength: 120, example: 'مصر'),
                        ]
                    )
                ),
            ]
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'User profile updated successfully',
                content: new OA\JsonContent(
                    example: [
                        'status' => 'success',
                        'message' => 'تم تحديث بيانات الملف الشخصي بنجاح.',
                        'data' => [
                            'id' => 2,
                            'photo' => 'http://localhost/storage/users/photos/avatar.jpg',
                            'name' => 'أحمد علي',
                            'email' => 'ahmed.erp@gmail.com',
                            'phone' => '01012345678',
                            'city' => 'القاهرة',
                            'country' => 'مصر',
                            'email_verified_at' => '2026-11-28T13:32:00+00:00',
                            'created_at' => '2026-11-28T13:30:00+00:00',
                            'updated_at' => '2026-12-03T10:35:00+00:00',
                        ],
                    ]
                )
            ),
            new OA\Response(
                response: 401,
                description: 'Missing or invalid Sanctum Bearer token',
                content: new OA\JsonContent(example: ['message' => 'Unauthenticated.'])
            ),
            new OA\Response(
                response: 422,
                description: 'Validation error (e.g. duplicate email or invalid photo)',
                content: new OA\JsonContent(
                    example: [
                        'message' => 'The email has already been taken.',
                        'errors' => ['email' => ['The email has already been taken.']],
                    ]
                )
            ),
        ]
    )]
    public function update(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'min:2', 'max:255'],
            'email' => ['sometimes', 'required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['sometimes', 'nullable', 'string', 'min:6', 'max:50'],
            'city' => ['sometimes', 'nullable', 'string', 'max:120'],
            'country' => ['sometimes', 'nullable', 'string', 'max:120'],
            'photo' => ['sometimes', 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $updates = [];

        foreach (['name', 'email', 'phone', 'city', 'country'] as $field) {
            if (array_key_exists($field, $validated)) {
                $updates[$field] = $validated[$field];
            }
        }

        if ($request->hasFile('photo')) {
            $oldPhoto = $user->photo;
            $updates['photo'] = $request->file('photo')->store('users/photos', 'public');
            MediaUrl::deletePublicFile($oldPhoto);
        } elseif ($request->exists('photo') && $request->input('photo') === null) {
            MediaUrl::deletePublicFile($user->photo);
            $updates['photo'] = null;
        }

        if ($updates !== []) {
            $user->forceFill($updates)->save();
            $user->refresh();
        }

        return response()->json([
            'status' => 'success',
            'message' => 'تم تحديث بيانات الملف الشخصي بنجاح.',
            'data' => $user->toProfileArray(),
        ]);
    }

    #[OA\Delete(
        path: '/api/profile-user/photo',
        summary: 'حذف الصورة الشخصية للمستخدم (Delete User Profile Photo)',
        description: 'Remove the authenticated user profile photo from storage and reset photo to null.',
        security: [['bearerAuth' => []]],
        tags: ['profile_user'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Profile photo removed',
                content: new OA\JsonContent(
                    example: [
                        'status' => 'success',
                        'message' => 'تم حذف الصورة الشخصية بنجاح.',
                        'data' => [
                            'id' => 2,
                            'photo' => null,
                            'name' => 'أحمد علي',
                            'email' => 'ahmed.erp@gmail.com',
                            'phone' => '01012345678',
                            'city' => 'القاهرة',
                            'country' => 'مصر',
                            'email_verified_at' => '2026-11-28T13:32:00+00:00',
                            'created_at' => '2026-11-28T13:30:00+00:00',
                            'updated_at' => '2026-12-03T10:36:00+00:00',
                        ],
                    ]
                )
            ),
            new OA\Response(
                response: 401,
                description: 'Missing or invalid Sanctum Bearer token',
                content: new OA\JsonContent(example: ['message' => 'Unauthenticated.'])
            ),
        ]
    )]
    public function destroyPhoto(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        MediaUrl::deletePublicFile($user->photo);

        if ($user->photo !== null) {
            $user->forceFill(['photo' => null])->save();
            $user->refresh();
        }

        return response()->json([
            'status' => 'success',
            'message' => 'تم حذف الصورة الشخصية بنجاح.',
            'data' => $user->toProfileArray(),
        ]);
    }
}
