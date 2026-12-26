<?php

use BernskioldMedia\Fortnox\Fortnox;

it('covers every file operation', function () {
    expectOperations('files', [
        'GET /3/archive' => fn (Fortnox $fortnox) => $fortnox->archive()->get(),
        'GET /3/archive?path=Avtal' => fn (Fortnox $fortnox) => $fortnox->archive()->inFolder('Avtal')->get(),
        'GET /3/archive/7' => fn (Fortnox $fortnox) => $fortnox->archive()->get(7),
        'POST /3/archive?path=Avtal' => fn (Fortnox $fortnox) => $fortnox->archive()->upload('text', 'a.txt', 'Avtal'),
        'POST /3/archive?folderid=f1' => fn (Fortnox $fortnox) => $fortnox->archive()->upload('text', 'a.txt', folderId: 'f1'),
        'DELETE /3/archive?path=Avtal' => fn (Fortnox $fortnox) => $fortnox->archive()->deletePath('Avtal'),
        'DELETE /3/archive/7' => fn (Fortnox $fortnox) => $fortnox->archive()->delete(7),
        'GET /3/inbox' => fn (Fortnox $fortnox) => $fortnox->inbox()->get(),
        'GET /3/inbox/inbox_v' => fn (Fortnox $fortnox) => $fortnox->inbox()->get('inbox_v'),
        'POST /3/inbox?folderid=inbox_v' => fn (Fortnox $fortnox) => $fortnox->inbox()->upload('text', 'a.txt', folderId: 'inbox_v'),
        'DELETE /3/inbox/7' => fn (Fortnox $fortnox) => $fortnox->inbox()->delete(7),
        'GET /api/fileattachments/attachments-v1?entitytype=F&entityid=1&entityid=2' => fn (Fortnox $fortnox) => $fortnox->fileAttachments()->for('F', 1, 2),
        'GET /api/fileattachments/attachments-v1/numberofattachments?entitytype=F&entityids=1&entityids=2' => fn (Fortnox $fortnox) => $fortnox->fileAttachments()->counts('F', 1, 2),
        'POST /api/fileattachments/attachments-v1' => fn (Fortnox $fortnox, array $data) => $fortnox->fileAttachments()->attach($data),
        'POST /api/fileattachments/attachments-v1/validateincludedonsend' => fn (Fortnox $fortnox, array $data) => $fortnox->fileAttachments()->validateIncludedOnSend($data),
        'PUT /api/fileattachments/attachments-v1/7' => fn (Fortnox $fortnox, array $data) => $fortnox->fileAttachments()->update(7, $data),
        'DELETE /api/fileattachments/attachments-v1/7' => fn (Fortnox $fortnox) => $fortnox->fileAttachments()->delete(7),
    ]);
});
