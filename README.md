# SerwerSMS - Laravel 13
- [English](README.en.md)

Klient PHP do komunikacji zdalnej z API v2 SerwerSMS.pl

Zalecane jest, aby komunikacja przez HTTPS API odbywała się z loginów utworzonych specjalnie do połączenia przez API. Konto użytkownika API można utworzyć w Panelu Klienta → Ustawienia interfejsów → HTTP API → Użytkownicy API.

## Instalacja

Instalacja odbywa się poprzez composer i dodanie do pliku composer.json poniższego kodu:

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

## Konfiguracja

Opublikuj plik konfiguracyjny:

```bash
php artisan vendor:publish --tag=serwersms-config
```

Dodaj dane logowania do pliku `.env`:

```
SERWERSMS_USERNAME=username
SERWERSMS_PASSWORD=password
SERWERSMS_API_URL=https://api2.serwersms.pl/
SERWERSMS_FORMAT=json
```

## Użycie w Laravel 13

W Laravel 13 zalecane jest wstrzykiwanie zależności. Obiekt `SerwerSMS` jest tworzony automatycznie przez kontener Laravel z danymi z pliku `.env`.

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

        echo 'Skolejkowano: '.$result->queued.'<br />';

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

            echo 'Skolejkowano: '.$result->queued.'<br />';

        } catch (SmsException $e) {
            echo 'ERROR: '.$e->getMessage();
        }
    }
}
```

## Wysyłka SMS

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

    echo 'Skolejkowano: '.$result->queued.'<br />';
    echo 'Niewysłano: '.$result->unsent.'<br />';

    foreach($result->items as $sms){
        
        echo 'ID: '.$sms->id.'<br />';
        echo 'NUMER: '.$sms->phone.'<br />';
        echo 'STATUS: '.$sms->status.'<br />';
        echo 'CZĘŚCI: '.$sms->parts.'<br />';
        echo 'WIADOMOŚĆ: '.$sms->text.'<br />';
        
    }

} catch(Exception $e){
    echo 'ERROR: '.$e->getMessage();
}
```

## Wysyłka spersonalizowanych SMS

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

    echo 'Skolejkowano: '.$result->queued.'<br />';
    echo 'Niewysłano: '.$result->unsent.'<br />';

    foreach($result->items as $sms){
  
        echo 'ID: '.$sms->id.'<br />';
        echo 'NUMER: '.$sms->phone.'<br />';
        echo 'STATUS: '.$sms->status.'<br />';
        echo 'CZĘŚCI: '.$sms->parts.'<br />';
        echo 'WIADOMOŚĆ: '.$sms->text.'<br />';
        
    } 

} catch(Exception $e){
    echo 'ERROR: '.$e->getMessage();
}
```

## Pobieranie raportów doręczeń

```php
try {

    $serwersms = app('sms');

    // Get messages reports
    $result = $serwersms->messages->reports(array('id' => array('aca3944055')));

    foreach($result->items as $sms){
  
        echo 'ID: '.$sms->id.'<br />';
        echo 'NUMER: '.$sms->phone.'<br />';
        echo 'STATUS: '.$sms->status.'<br />';
        echo 'SKOLEJKOWANO: '.$sms->queued.'<br />';
        echo 'WYSŁANO: '.$sms->sent.'<br />';
        echo 'DORĘCZONO: '.$sms->delivered.'<br />';
        echo 'NADAWCA: '.$sms->sender.'<br />';
        echo 'TYP: '.$sms->type.'<br />';
        echo 'WIADOMOŚĆ: '.$sms->text.'<br />';
        
    }

} catch(Exception $e){
    echo 'ERROR: '.$e->getMessage();
}
```

## Pobieranie wiadomości przychodzących

```php
try {

    $serwersms = app('sms');

    // Get recived messages
    $result = $serwersms->messages->recived('ndi');

    foreach($result->items as $sms){
  
        echo 'ID: '.$sms->id.'<br />';
        echo 'TYP: '.$sms->type.'<br />';
        echo 'NUMER: '.$sms->phone.'<br />';
        echo 'DATA: '.$sms->recived.'<br />';
        echo 'CZARNA LISTA: '.$sms->blacklist.'<br />';
        echo 'WIADOMOŚĆ: '.$sms->text.'<br />';
        
    }

} catch(Exception $e){
    echo 'ERROR: '.$e->getMessage();
}
```

## Wymagania

php >=8.3

Laravel = 13.*

## Dokumentacja

http://dev.serwersms.pl

Konsola API

http://apiconsole.serwersms.pl/
