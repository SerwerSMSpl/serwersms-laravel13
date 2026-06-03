# SerwerSMS - Laravel 13
- [Polish](README.md)

PHP client for remote communication with SerwerSMS.pl API v2

It is recommended that communication through the HTTPS API be conducted from logins created specifically for API connections. An API user account can be created in the Client Panel → Interface Settings → HTTP API → API Users.

## Installation

Install via composer by adding the following to your `composer.json`:

```json
{
    "require": {
        "serwersms/laravel13": "dev-master"
    },
    "repositories": [{
        "type": "vcs",
        "url": "https://github.com/SerwerSMSpl/serwersms-laravel13.git"
    }]
}
```

## Configuration

Publish the configuration file:

```bash
php artisan vendor:publish --tag=serwersms-config
```

Add your credentials to the `.env` file:

```
SERWERSMS_USERNAME=username
SERWERSMS_PASSWORD=password
SERWERSMS_API_URL=https://api2.serwersms.pl/
SERWERSMS_FORMAT=json
```

## Usage in Laravel 13

In Laravel 13 the recommended approach is dependency injection. The `SerwerSMS` object is created automatically by the Laravel container using credentials from the `.env` file.

### Route

```php
use SerwerSms\SerwerSMS;
use SerwerSms\Exceptions\SmsException;

Route::get('/send', function (SerwerSMS $serwersms) {
    try {
        $result = $serwersms->messages->sendSms(
            array('+48500600700', '+48600700800'),
            'Test FULL message',
            'INFORMACJA',
            array('test' => true, 'details' => true)
        );

        echo 'Queued: '.$result->queued.'<br />';

    } catch (SmsException $e) {
        echo 'ERROR: '.$e->getMessage();
    }
});
```

### Controller

```php
use SerwerSms\SerwerSMS;
use SerwerSms\Exceptions\SmsException;

class SmsController extends Controller
{
    public function __construct(private SerwerSMS $serwersms) {}

    public function send()
    {
        try {
            $result = $this->serwersms->messages->sendSms(
                array('+48500600700', '+48600700800'),
                'Test FULL message',
                'INFORMACJA',
                array('test' => true, 'details' => true)
            );

            echo 'Queued: '.$result->queued.'<br />';

        } catch (SmsException $e) {
            echo 'ERROR: '.$e->getMessage();
        }
    }
}
```

## Sending SMS

```php
try {

    $serwersms = app('sms');

    // SMS FULL
    $result = $serwersms->messages->sendSms(
            array(
                    '+48500600700',
                    '+48600700800'
            ),
            'Test FULL message',
            'INFORMACJA',
            array(
                    'test' => true,
                    'details' => true
            )
    );

    // SMS ECO
    $result = $serwersms->messages->sendSms(
            array(
                    '+48500600700',
                    '+48600700800'
            ),
            'Test ECO message',
            null,
            array(
                    'test' => true,
                    'details' => true
            )
    );

    // VOICE from text
    $result = $serwersms->messages->sendVoice(
            array(
                    '+48500600700',
                    '+48600700800'
            ),
            array(
                    'text' => 'Test message',
                    'test' => true,
                    'details' => true
            )
    );

    // MMS
    $list = $serwersms->files->index('mms');
    $result = $serwersms->messages->sendMms(
            array(
                    '+48500600700',
                    '+48600700800'
            ),
            'MMS Title',
            array(
                    'test' => true,
                    'file_id' => $list->items[0]->id,
                    'details' => true
            )
    );

    echo 'Queued: '.$result->queued.'<br />';
    echo 'Unsent: '.$result->unsent.'<br />';

    foreach($result->items as $sms){
        
        echo 'ID: '.$sms->id.'<br />';
        echo 'PHONE: '.$sms->phone.'<br />';
        echo 'STATUS: '.$sms->status.'<br />';
        echo 'PARTS: '.$sms->parts.'<br />';
        echo 'MESSAGE: '.$sms->text.'<br />';
        
    }

} catch(Exception $e){
    echo 'ERROR: '.$e->getMessage();
}
```

## Sending personalized SMS

```php
try {

    $serwersms = app('sms');

    $messages[] = array(
        'phone' => '500600700',
        'text' => 'First message'
    );
    $messages[] = array(
        'phone' => '600700800',
        'text' => 'Second message'
    );

    $result = $serwersms->messages->sendPersonalized(
        $messages,
        'INFORMACJA',
        array(
            'test' => true,
            'details' => true
        )
    );

    echo 'Queued: '.$result->queued.'<br />';
    echo 'Unsent: '.$result->unsent.'<br />';

    foreach($result->items as $sms){
  
        echo 'ID: '.$sms->id.'<br />';
        echo 'PHONE: '.$sms->phone.'<br />';
        echo 'STATUS: '.$sms->status.'<br />';
        echo 'PARTS: '.$sms->parts.'<br />';
        echo 'MESSAGE: '.$sms->text.'<br />';
        
    } 

} catch(Exception $e){
    echo 'ERROR: '.$e->getMessage();
}
```

## Retrieving delivery reports

```php
try {

    $serwersms = app('sms');

    // Get messages reports
    $result = $serwersms->messages->reports(array('id' => array('aca3944055')));

    foreach($result->items as $sms){
  
        echo 'ID: '.$sms->id.'<br />';
        echo 'PHONE: '.$sms->phone.'<br />';
        echo 'STATUS: '.$sms->status.'<br />';
        echo 'QUEUED: '.$sms->queued.'<br />';
        echo 'SENT: '.$sms->sent.'<br />';
        echo 'DELIVERED: '.$sms->delivered.'<br />';
        echo 'SENDER: '.$sms->sender.'<br />';
        echo 'TYPE: '.$sms->type.'<br />';
        echo 'MESSAGE: '.$sms->text.'<br />';
        
    }

} catch(Exception $e){
    echo 'ERROR: '.$e->getMessage();
}
```

## Retrieving incoming messages

```php
try {

    $serwersms = app('sms');

    // Get received messages
    $result = $serwersms->messages->recived('ndi');

    foreach($result->items as $sms){
  
        echo 'ID: '.$sms->id.'<br />';
        echo 'TYPE: '.$sms->type.'<br />';
        echo 'PHONE: '.$sms->phone.'<br />';
        echo 'DATE: '.$sms->recived.'<br />';
        echo 'BLACKLIST: '.$sms->blacklist.'<br />';
        echo 'MESSAGE: '.$sms->text.'<br />';
        
    }

} catch(Exception $e){
    echo 'ERROR: '.$e->getMessage();
}
```

## Requirements

php >=8.3

Laravel = 13.*

## Documentation

http://dev.serwersms.pl

API Console

http://apiconsole.serwersms.pl/
