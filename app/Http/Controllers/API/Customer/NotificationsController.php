<?php

namespace App\Http\Controllers\API\Customer;

//use App\Filament\Resources\NotificationResource;
use App\Http\Controllers\API\APIController;
use App\Http\Resources\Customer\government\NotificationsResource;
use App\Models\Customer;
use App\Models\Notification;
use Carbon\Carbon;
use Illuminate\Http\Request;

class NotificationsController extends APIController
{
    public function index()
    {
        $iduser = auth()->id();
        $customer = Customer::find($iduser);


        $userCreatedAt = Carbon::parse($customer->created_at);


        $query = Notification::query();

$query->where(function($q) use ($iduser) {
    $q->where('send_to', 'All')
        ->orWhere('user_name', '=', $iduser);
})
    ->where('date', '>=', Carbon::today())
    ->whereTime('time', '<=', Carbon::now()->format('H:i:s'))
    ->whereRaw("STR_TO_DATE(CONCAT(date, ' ', time), '%Y-%m-%d %H:%i:%s') >= ?", [$userCreatedAt]);

        $notifications = $query->get();


        return $this->sendResponce(NotificationsResource::collection($notifications), 'true', 200);
    }

    public function show($id)
    {
        $iduser = auth()->id();
        $customer = Customer::find($iduser);
        if (!$customer) {
            return $this->sendResponce(null, 'Customer not found', 404);
        }
        $userCreatedat = Carbon::parse($customer->created_at);
        $notification = Notification::find($id);
        if (!$notification) {
            return $this->sendResponce(null, 'Notification not found', 404);
        }
        $notificationDateTime = Carbon::createFromFormat('Y-m-d H:i:s', $notification->date . ' ' . $notification->time);
        if ($notificationDateTime->lessThan($userCreatedat)) {
            return $this->sendResponce(null, 'No notification', 200);
        }
        if ($notification->user_name != $iduser && $notification->send_to != 'All') {
            return $this->sendResponce(null, 'No permission to view this notification', 403);
        }
        $now = Carbon::now();
        $notificationDate = Carbon::parse($notification->date);
        $notificationTime = Carbon::parse($notification->time);
        if ($notificationDate->lt(Carbon::today()) || $notificationTime->gt($now)) {
            return $this->sendResponce(null, 'Notification not active yet', 200);
        }


        if ($notification->status != 'ready') {
            $notification->status = 'ready';
            $notification->save();
        }

        return $this->sendResponce(NotificationsResource::make($notification), 'true', 200);
    }

}

