<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Support\Carbon;

class Enquiry extends Model
{
    use HasFactory, SoftDeletes, HasUuids;
    
    protected $fillable = [
        'center_id',
        'name',
        'dob',
        'mobile',
        'email',
        'state',
        'city',
        'address',
        'pincode',
        'occupation',
        'organisation',
        'guardian_name',
        'guardian_contact',
        'guardian_occupation',
        'guardian_organisation',
        'annual_income',
        'academic',
        'computer_skills',
        'has_experience',
        'total_exp_years',
        'total_exp_months',
        'company_name',
        'designation',
        'why_digital_marketing',
        'interested_for_job',
        'lead_source',
        'preferred_joining_date',
        'slot_day_type',
        'response_log',
    ];

    protected $casts = [
        'dob' => 'date:d/m/Y',
        'preferred_joining_date' => 'date:d/m/Y',
        'declaration' => 'boolean',
    ];

    protected function asDateTime($value)
    {
        if (is_string($value) && preg_match('/^\d{1,2}\/\d{1,2}\/\d{4}$/', trim($value))) {
            $parsed = Carbon::createFromFormat('d/m/Y', trim($value));
            $errors = Carbon::getLastErrors();
            if ($parsed && (!$errors || ($errors['warning_count'] === 0 && $errors['error_count'] === 0))) {
                return $parsed->startOfDay();
            }
        }

        return parent::asDateTime($value);
    }

    public function uniqueIds(): array
    {
        return ['uuid']; // Tells Laravel to auto-generate a UUID for this column
    }

    protected static function convertToServerTime($dateStr, $clientTz = null, $isEndDate = false)
    {
        if (empty($dateStr)) {
            return null;
        }

        try {
            $serverTz = config('app.timezone') ?: date_default_timezone_get();
            $dateStr = trim($dateStr);
            $hasTime = (strlen($dateStr) > 10 || strpos($dateStr, ':') !== false);

            if (!$hasTime) {
                $dateStr .= $isEndDate ? ' 23:59:59' : ' 00:00:00';
            }

            if (!empty($clientTz)) {
                $carbon = Carbon::parse($dateStr, $clientTz)->setTimezone($serverTz);
            } else {
                $carbon = Carbon::parse($dateStr)->setTimezone($serverTz);
            }

            return $carbon->toDateTimeString();
        } catch (\Throwable $e) {
            return $dateStr;
        }
    }

    
    public static function getWalkinLeads($requestData = [])
    {
       
        if ($requestData instanceof \Illuminate\Http\Request) {
            $requestData = $requestData->all();
        }
        $query = self::query();

        // Client timezone (e.g. 'Asia/Kolkata', '+05:30', 'UTC')
        $clientTz = $requestData['timezone'] ?? $requestData['time_zone'] ?? $requestData['tz'] ?? null;

        // Date / Datetime range filtering on created_at using startdate and enddate (converted to server timezone)
        $startDate = $requestData['startdate'] ?? $requestData['start_date'] ?? null;
        if (!empty($startDate)) {
            
            $convertedStart = static::convertToServerTime($startDate, $clientTz, false);
            $query->where('created_at', '>=', $convertedStart);
        }

        $endDate = $requestData['enddate'] ?? $requestData['end_date'] ?? null;
        if (!empty($endDate)) {
            $convertedEnd = static::convertToServerTime($endDate, $clientTz, true);
            $query->where('created_at', '<=', $convertedEnd);
        }

        // Filter by fillable fields (exact value matching)
        $fillableFields = (new static)->getFillable();
        $fillableFields[] = 'id';

        // Keys that shouldn't be processed as standard column equality filters
        $reservedKeys = ['startdate', 'start_date', 'enddate', 'end_date', 'timezone', 'time_zone', 'tz', 'limit', 'per_page', 'page_limit', 'page', 'paginate', 'order_by', 'sort_by', 'order_direction', 'sort_order', 'search', 'keyword'];

        foreach ($fillableFields as $field) {
            if ($field === 'created_at' && (!empty($startDate) || !empty($endDate))) {
                continue;
            }

            if (isset($requestData[$field]) && $requestData[$field] !== '' && !in_array($field, $reservedKeys)) {
                $val = is_string($requestData[$field]) ? trim($requestData[$field]) : $requestData[$field];
                if ($field === 'created_at') {
                    $convertedSingle = static::convertToServerTime($val, $clientTz, false);
                    $query->where('created_at', $convertedSingle);
                } else {
                    $query->where($field, $val);
                }
            }
        }

        // Search / Keyword filter (exact value match across fields when 'search' or 'keyword' parameter is provided)
        if (!empty($requestData['search']) || !empty($requestData['keyword'])) {
            $search = is_string($requestData['search'] ?? $requestData['keyword']) ? trim($requestData['search'] ?? $requestData['keyword']) : ($requestData['search'] ?? $requestData['keyword']);
            $query->where(function ($q) use ($search, $fillableFields) {
                $first = true;
                foreach ($fillableFields as $field) {
                    if ($field === 'created_at' || $field === 'response_log') {
                        continue;
                    }
                    if ($first) {
                        $q->where($field, $search);
                        $first = false;
                    } else {
                        $q->orWhere($field, $search);
                    }
                }
            });
        }

        // Sorting
        $sortBy = $requestData['sort_by'] ?? $requestData['order_by'] ?? 'created_at';
        $sortOrder = strtolower($requestData['sort_order'] ?? $requestData['order_direction'] ?? 'desc');
        if (!in_array($sortOrder, ['asc', 'desc'])) {
            $sortOrder = 'desc';
        }
        if (in_array($sortBy, $fillableFields) || in_array($sortBy, ['id', 'created_at', 'updated_at'])) {
            $query->orderBy($sortBy, $sortOrder);
        } else {
            $query->orderBy('created_at', 'desc');
        }

        // Optional Limit & Pagination (defaults to fetching all records if limit is omitted)
        $limit = $requestData['limit'] ?? $requestData['per_page'] ?? $requestData['page_limit'] ?? null;

        if (!empty($requestData['paginate']) || isset($requestData['page'])) {
            $perPage = ($limit !== null && $limit !== 'all' && (int)$limit > 0) ? (int)$limit : 15;
            return $query->paginate($perPage);
        }

        if ($limit !== null && $limit !== 'all' && (int)$limit > 0) {
            return $query->limit((int)$limit)->get();
        }

        return $query->get();
    }
}
