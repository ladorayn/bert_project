import Buku from "@/components/master/buku/Buku.vue";
import BukuAdd from "@/components/master/buku/BukuAdd.vue";
import BukuDetail from "@/components/master/buku/BukuDetail.vue";
import BukuEdit from "@/components/master/buku/BukuEdit.vue";
import BukuUpload from "@/components/master/buku/BukuUpload.vue";

let routesBuku= [
    {
        path: '',
        meta: {
          title: "BERT",
        },
        name: "Buku",
        component: Buku
      },
      {
        path: 'add',
        meta: {
          title: "BERT",
        },
        name: "BukuAdd",
        component: BukuAdd
      },
    
      {
        path: 'edit/:id',
        meta: {
          title: "BERT",
        },
        name: "BukuEdit",
        component: BukuEdit
      },
    
      {
        path: 'detail/:id',
        meta: {
          title: "BERT",
        },
        name: "BukuDetail",
        component: BukuDetail
      },
    
      {
        path: 'upload',
        meta: {
          title: "BERT",
        },
        name: "BukuUpload",
        component: BukuUpload
      },
    
]

export default routesBuku
  