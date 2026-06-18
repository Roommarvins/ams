# HTU AMS — Architecture Overview

HTU AMS uses **three parallel communication layers**. Each layer reuses the same `conversations` + `messages` infrastructure but applies different access rules.

## Communication layers

```mermaid
flowchart TB
    subgraph Layer1["1:1 Mentorship (legacy)"]
        MR[mentorship_requests]
        C1[conversations.type = mentorship]
        MR --> C1
    end

    subgraph Layer2["Group Mentorship (new)"]
        MG[mentorship_groups]
        MGM[mentorship_group_members]
        C2[conversations.type = mentorship_group]
        CP[conversation_participants]
        MG --> MGM
        MG --> C2
        C2 --> CP
    end

    subgraph Layer3["Alumni Peer (existing)"]
        C3[conversations.type = alumni_peer]
        CP2[conversation_participants]
        C3 --> CP2
    end

    C1 --> MSG[messages]
    C2 --> MSG
    C3 --> MSG
```

| Layer | Who participates | How access is enforced | Send when |
|-------|------------------|------------------------|-----------|
| **1:1 Mentorship** | Student + assigned alumni via `mentorship_requests` | `ConversationPolicy` + mentorship status | `accepted` only; read-only when `completed` |
| **Group Mentorship** | Mentor + admin-enrolled students via `conversation_participants` | `MentorshipGroupPolicy` + group status + participants | `active` only; read-only when `completed` |
| **Alumni Peer** | Any two approved alumni | `UserPolicy::messageAsAlumniPeer` + participants | Always (MVP) |

## Group mentorship flow

1. **Admin** creates group (`draft`), bulk-adds approved students (closed enrollment — no self-join).
2. **Admin** assigns alumni mentor → status `pending_mentor`.
3. **Alumni** accepts → status `active`, `MentorshipGroupService::createGroupConversation()` creates thread + participants.
4. All participants message via `/conversations/{id}` (shared `MessageController`, `ams-chat.js`).
5. **Admin** sets `completed` → group chat read-only.

Legacy 1:1 mentorship requests are unchanged and run in parallel.

## Announcements

| Path | Description |
|------|-------------|
| Admin CRUD | Direct publish via `published_at` |
| Public feed | `/announcements` — likes + comments on detail page |
| Alumni submissions | `announcement_submissions` queue → admin approve creates `Announcement` + sets `published_at` |

## Key services

- `ConversationService` — inbox queries, unread counts, 1:1 + peer thread creation
- `MentorshipGroupService` — group lifecycle, bulk member insert, group conversation creation

## Security

- Policies on all mutating actions
- FormRequest validation
- Route-model scoping (`mentorshipGroup` alumni IDOR, `conversation` participant scope)
- Throttle: messages 30/min, comments 10/min
- AuditLog on group create, mentor accept, submission approve
