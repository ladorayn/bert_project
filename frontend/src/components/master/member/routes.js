import Member from "@/components/master/member/Member.vue";
import MemberAdd from "@/components/master/member/MemberAdd.vue";
import MemberDetail from "@/components/master/member/MemberDetail.vue";
import MemberEdit from "@/components/master/member/MemberEdit.vue";
import MemberUpload from "@/components/master/member/MemberUpload.vue";

let routesMember= [
    {
        path: '',
        meta: {
          title: "BERT",
        },
        name: "Member",
        component: Member
      },
      {
        path: 'add',
        meta: {
          title: "BERT",
        },
        name: "MemberAdd",
        component: MemberAdd
      },
    
      {
        path: 'edit/:id',
        meta: {
          title: "BERT",
        },
        name: "MemberEdit",
        component: MemberEdit
      },
    
      {
        path: 'detail/:id',
        meta: {
          title: "BERT",
        },
        name: "MemberDetail",
        component: MemberDetail
      },
    
      {
        path: 'upload',
        meta: {
          title: "BERT",
        },
        name: "MemberUpload",
        component: MemberUpload
      },
    
]

export default routesMember
  