<?php
declare(strict_types=1);

final class RegistrationController extends Controller
{
    private RegistrationModel $registrations;

    public function __construct()
    {
        $this->registrations = new RegistrationModel();
    }

    // POST /events/{id}/register
    public function store(string $id): void
    {
        $me = Auth::requireLogin();
        Csrf::verify();
        $eventId = $this->toId($id);
        if ($eventId === null) {
            abort(404, 'Sự kiện không tồn tại.');
        }

        $pricing = Tickets::find((string)($_POST['ticket'] ?? ''));
        if ($pricing === null) {
            Flash::set('error', 'Hãy chọn loại vé.');
            $this->redirect("/events/$eventId");
        }
        try {
            $this->registrations->register($eventId, $me->id, $pricing);
            Flash::set('success', 'Đăng ký thành công (' . $pricing->label() . ').');
            $this->redirect('/my-events');
        } catch (DomainException $ex) {
            if ($ex->getMessage() === 'Sự kiện không tồn tại.') {
                abort(404, $ex->getMessage());
            }
            Flash::set('error', $ex->getMessage());
            $this->redirect("/events/$eventId");
        }
    }

    // GET /my-events
    public function index(): void
    {
        $me = Auth::requireLogin();
        $this->view('registrations/index', [
            'title' => 'Sự kiện của tôi',
            'rows'  => $this->registrations->listFor($me->id),
        ]);
    }

    // POST /registrations/{id}/cancel
    public function cancel(string $id): void
    {
        $me=Auth::requireLogin();Csrf::verify();$rid=$this->toId($id);$row=$rid?$this->registrations->find($rid):null;if(!$row)abort(404,'Lượt đăng ký không tồn tại.');
        if((int)$row['user_id']!==$me->id)abort(403,'Bạn không thể huỷ đăng ký của người khác.');
        if(new DateTimeImmutable($row['start_at'])<=new DateTimeImmutable()){Flash::set('error','Sự kiện đã diễn ra, không thể huỷ.');$this->redirect('/my-events');}
        $this->registrations->cancel($rid);Flash::set('success','Đã huỷ đăng ký "'.$row['title'].'".');$this->redirect('/my-events');
    }
}
