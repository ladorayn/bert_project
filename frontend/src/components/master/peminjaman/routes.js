import Peminjaman from "@/components/master/peminjaman/Peminjaman.vue";
import PeminjamanAdd from "@/components/master/peminjaman/PeminjamanAdd.vue";
import PeminjamanDetail from "@/components/master/peminjaman/PeminjamanDetail.vue";
import PeminjamanEdit from "@/components/master/peminjaman/PeminjamanEdit.vue";
import PeminjamanUpload from "@/components/master/peminjaman/PeminjamanUpload.vue";

let routesPeminjaman= [
    {
        path: '',
        meta: {
          title: "BERT",
        },
        name: "Peminjaman",
        component: Peminjaman
      },
      {
        path: 'add',
        meta: {
          title: "BERT",
        },
        name: "PeminjamanAdd",
        component: PeminjamanAdd
      },
    
      {
        path: 'edit/:id',
        meta: {
          title: "BERT",
        },
        name: "PeminjamanEdit",
        component: PeminjamanEdit
      },
    
      {
        path: 'detail/:id',
        meta: {
          title: "BERT",
        },
        name: "PeminjamanDetail",
        component: PeminjamanDetail
      },
    
      {
        path: 'upload',
        meta: {
          title: "BERT",
        },
        name: "PeminjamanUpload",
        component: PeminjamanUpload
      },
    
]

export default routesPeminjaman
  