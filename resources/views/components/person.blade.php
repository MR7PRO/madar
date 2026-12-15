<a class="person" href="{{ route('members.show', $member) }}"><span
        class="avatar av{{ $member->id % 5 }}">{{ mb_substr($member->name, 0, 1) }}</span><span>{{ $member->name }}<small
            dir="ltr">{{ $member->phone }}</small></span></a>
