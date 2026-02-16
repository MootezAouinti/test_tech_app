<?php

namespace App\OpenApi;

/**
 * @OA\Schema(
 *   schema="Customer",
 *   @OA\Property(property="id", type="integer", example=1),
 *   @OA\Property(property="name", type="string", example="Acme Corp"),
 *   @OA\Property(property="email", type="string", example="contact@acme.test"),
 *   @OA\Property(property="phone", type="string", nullable=true, example="+21600000000"),
 *   @OA\Property(property="address", type="string", nullable=true, example="Tunis"),
 *   @OA\Property(property="created_at", type="string", format="date-time"),
 *   @OA\Property(property="updated_at", type="string", format="date-time")
 * )
 *
 * @OA\Schema(
 *   schema="CustomerCreate",
 *   required={"name","email"},
 *   @OA\Property(property="name", type="string", maxLength=255),
 *   @OA\Property(property="email", type="string", format="email", maxLength=255),
 *   @OA\Property(property="phone", type="string", nullable=true, maxLength=50),
 *   @OA\Property(property="address", type="string", nullable=true, maxLength=255)
 * )
 *
 * @OA\Schema(
 *   schema="CustomerUpdate",
 *   @OA\Property(property="name", type="string", maxLength=255),
 *   @OA\Property(property="email", type="string", format="email", maxLength=255),
 *   @OA\Property(property="phone", type="string", nullable=true, maxLength=50),
 *   @OA\Property(property="address", type="string", nullable=true, maxLength=255)
 * )
 *
 * @OA\Schema(
 *   schema="Service",
 *   @OA\Property(property="id", type="integer", example=10),
 *   @OA\Property(property="customer_id", type="integer", example=1),
 *   @OA\Property(property="title", type="string", example="Website Maintenance"),
 *   @OA\Property(property="description", type="string", nullable=true, example="Monthly updates..."),
 *   @OA\Property(property="status", type="string", enum={"pending","in_progress","completed"}, example="in_progress"),
 *   @OA\Property(property="price", type="number", format="float", example=500),
 *   @OA\Property(property="started_at", type="string", nullable=true, format="date-time"),
 *   @OA\Property(property="ended_at", type="string", nullable=true, format="date-time"),
 *   @OA\Property(property="created_at", type="string", format="date-time"),
 *   @OA\Property(property="updated_at", type="string", format="date-time")
 * )
 *
 * @OA\Schema(
 *   schema="ServiceCreate",
 *   required={"customer_id","title","status","price"},
 *   @OA\Property(property="customer_id", type="integer"),
 *   @OA\Property(property="title", type="string", maxLength=255),
 *   @OA\Property(property="description", type="string", nullable=true),
 *   @OA\Property(property="status", type="string", enum={"pending","in_progress","completed"}),
 *   @OA\Property(property="price", type="number", format="float"),
 *   @OA\Property(property="started_at", type="string", nullable=true, format="date-time"),
 *   @OA\Property(property="ended_at", type="string", nullable=true, format="date-time")
 * )
 *
 * @OA\Schema(
 *   schema="ServiceUpdate",
 *   @OA\Property(property="title", type="string", maxLength=255),
 *   @OA\Property(property="description", type="string", nullable=true),
 *   @OA\Property(property="status", type="string", enum={"pending","in_progress","completed"}),
 *   @OA\Property(property="price", type="number", format="float"),
 *   @OA\Property(property="started_at", type="string", nullable=true, format="date-time"),
 *   @OA\Property(property="ended_at", type="string", nullable=true, format="date-time"),
 *   @OA\Property(property="customer_id", type="integer")
 * )
 *
 * @OA\Schema(
 *   schema="Error",
 *   @OA\Property(property="message", type="string", example="Validation error."),
 *   @OA\Property(property="errors", type="object")
 * )
 */
class Schemas {}
