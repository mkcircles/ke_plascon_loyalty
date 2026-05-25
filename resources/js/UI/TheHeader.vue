<template>
    <nav class="flex items-center justify-between flex-wrap border-b-2 px-3 py-2">
        <div class="flex items-center flex-no-shrink text-white mr-6">
            <img class="block lg:hidden h-12 w-auto" :src="logo" alt="Kansai Plascon" />
            <img class="hidden lg:block h-12 w-auto" :src="logo" alt="Kansai Plascon" />
        </div>
        <div class="block lg:hidden">
            <button
                class="flex items-center px-3 py-2 border rounded text-teal-lighter border-teal-light hover:text-white hover:border-white">
                <svg class="h-3 w-3" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                    <title>Menu</title>
                    <path d="M0 3h20v2H0V3zm0 6h20v2H0V9zm0 6h20v2H0v-2z" />
                </svg>
            </button>
        </div>
        <div class="w-full block flex-grow lg:flex lg:items-center lg:w-auto">
            <div class="text-sm lg:flex-grow">

            </div>
            <div>

                <span v-for="menu in navigation" :key="menu.name">


                    <router-link :to="menu.to" v-if="checkRole(menu.role)"
                        class=" inline-block text-xs font-bold uppercase text-gray-700 mt-4 mx-2 lg:inline-block lg:mt-0 text-teal-lighter hover:text-red-400">
                        <span class="mr-1">{{ menu.name }}</span>
                        <span class="mr-1" v-if="menu.subMenu"> <svg width="24px" height="24px" viewBox="0 0 24 24"
                                xmlns="http://www.w3.org/2000/svg">
                                <rect x="0" fill="none" width="24" height="24" />
                                <g>
                                    <path d="M7 10l5 5 5-5" />
                                </g>
                            </svg></span>
                    </router-link>

                </span>


                <a href="#" @click.prevent="signOut"
                    class="inline-block text-sm px-4 py-2 leading-none  text-red-600 hover:text-red-900 text-white  mt-4 ml-5 lg:mt-0">Sign
                    Out</a>

            </div>

        </div>
    </nav>
</template>

<script setup>
import { useAuthStore } from '@/store/user';
import { ref } from 'vue'
import router from '@/Router/index'
import { TheDropDownItem, TheDropDownMenu } from "vue3-dropdown-navbar";

const store = useAuthStore();

const logo = 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAYcAAACBCAMAAAAc7oblAAAAk1BMVEX////QFCzOAB7PBCXkh5HZWWXNABDPACLQESrOABbOABrPACHOABTOAB30y9DPCyfMAADigIn44+TbVGPNAAzvub/++Pn77O7utLrpoqnnk5zheoTWO0z21Nj++vv99PX3297SITfea3brq7HyxcrpnaXUMELgc37dY3DZTVz43+LljZbYQlPUKT7WPU3nlp7ZSFmc2hCDAAAW0ElEQVR4nO1d63qiOhQtoJCEYFChqIhyE/FWff+nOwREQhLQ9nSm7dT1Z76piJCVfd9JXl6+P9bePhilrjtLks1h4G/jfDi9HJfLLDudokihiKLTKcuWy+NlOszjrT84bJJk5rrpKNh7669+gZ+K1SRIZ/PNOL9kkeHYtu3oGGMIEbJU0zA0jRACKig1rv8vPtE0wzBVCyEIi2/p5feNKLvk4818lgaT169+vW8OL3CTzSC+RKgYOAyRZRp0uJXPACXIMC0EsePY1mkXHwpORt5Xv/I3wmoduPPzdhfhcvBVg3zOyPeTYqiFuOi2Hl3iAyVk9dXD8FVYvU7S5DweLrVi+Iup/+dHX04JZaQgBJ92/jlJJ6+/hpDV2kvnhzxDNoaWqn3R+AsAmmlBbKMsP8xTb/0v0/G6DpNDfCTF/P8+48+hlA/skGN8SML1v2bRVx5lYGk68G+o/08ApQM65rJgY/9v2I5XL5j7U+XHMMCiYkOZ+vPA+8mi4QXn+Kg5yNR+GgMsCsuBqKLaBD/QzV3vZ+OpoqOfJwRyFKKBdGU6nk1+TnDuBZvCHcI/WwpkKCQDFw7VTxAMbzQYnnAhBl89Zn8MhWDg03DwjWNxb7SYRtj658RABNAsHE0X35CLVbAZnuBv4KBGwQU6DTfBN/JqJ26cmegXcVADaMjMtu7kqwmgCM4XBZr/rj24B2JC5bIJvpiEQSEI/4hr+nEAUojF4MuoSP0Iqb+ehAqAWCjy079PwmgLkPnkgAUwEfBHf5OEYFCYhCcJIkBhLP6WgvI2kaM+SegCUJ1o8+cDi9nORk8S+kGQvZv9SRJGPsbaV7/lj4CGsf+n9NPszX4ahYcBTPvtDwiFt1Dw7w3WPgaClcXnWoq9D59W4QMACPr7T2MhiPHTQfoggIq3n2MoRjk25T9RNjEapvrbUbZ6ap29hybO/390F+S6ITJANBVicMqOu2G+HQ9+N8Z+nOfD6S6LNF3eDmHo+f+TiTCGPAvEsHSwHI4T2kj9jZLvX4/1JAySsj8XCu2JBozDD9944qttjQQMiJb5YrT/OcXyL4AXJtujCbnasKn6H6tTrM+KxbJKVOcUz58UPITXSRJneivcApZy/sDgzTLI3AWY+nHwA/oUvhPWI//kGOwgwuy9kd1kykZtRUDiC4XY9T4I0mSwpUbq1yP3F7MgECbqOo012BrI6bvCibnGmGfDOSYtgfKC2bZwDwjUMbo6bb8dhmlBXbei3XAwClo9mN786DA5OUPbPMzCfocbaTL14YgRhdDdXiIITeouK09woA49trLdecRM3FU6ZHx/gC8P2uu50XxLwzHj+Y4OSw1/1ZKRnwOiIRhd5szAFVFYIxMGSB5gYbVt7DNwds3NwkOGrCcHDwIQaGaLZvSCndMMK4zvto/vM+t2LxS5N3Zmb6r1zLe+C4BYVpbcdHoaNSOrZnfMdUpu8gOccc2atwDwx0oCMBCka3dtx8Gwt78EEBNBbOt0hbD1OS26BDVBw3rbiIRGens75o2TZRh1csrzkfUtSSAGXYdrV3CcwnuzNG70gGUr+WYWrGloRd3sneUgWUmRIN0Gu/EmSb2RO0vmi+1St6Hx/98bIGtQM5E2P03gvJuGgX77XTy9fvl1IO8KAGYHJIkuwHl5HVOt8DYkkA8FsBy7CO9naVBmucotB9xkMTzpzPVEV86CAgjnU0dvv5KG7cs8FXS2N8uxpPjFvTl3gUEXzzcoJjaw8KK+4xHd7qIfumjwndtFTn1RoluKDNrJH8sRXxTcLhoBMG1jJyVC03ZTCSKRCKDiaNGRwfSU+nqiH7uEPx0rjWtuOFO3M2HpLjH3+4C033fZEi81dtsYEioTRh1Ix/h2qePLf3KsNzRcDbR3ceTTkSy7HpxisiEsE5gfso2MW+0ov1nocBcCVRt3p5EX9YyzGi9DhlFWPSHBedh33UuitmcN5Mk9sQFzxktVNS2Ac7nG2oPmdfSx7PcGjDRcTcNM7+rO6NNuJc6NQGtD7rPXTCIPAHUUSya4fSGB45502euyujfQt/0PGFZ8Wae7lYF9xmadScR/fkbNp+jMfZjUT6/hq0icGyIciWqaNzTo1xHx7S4zBZS7Kb+9Ug825uely89wCjPuuBHHgxn1FrdSfH2Hexk1X6WXQf+BEop3ZLI8SJiBYSPdIOLH5e025YB9nf6bm95RHOFmaaMG9WrcXo+wg4VCC3aottbTXxU1yfjpO5RIGQBd0X6bBzTtzx3n5ZB1Clf76QB6JLItHiFqRhOKxC1vn1oD7qPAZp4d7qrvnhsDgDklFza1VVyJ1jqTV6Wr0XikzJdWP4cW3N/3uuyOnd5DiwfYJTX1xaV7BfDdgvAcUp/r0Qbt0c3cqRKdntSKSZxMcaucqS4r6zG+zXAAQvbyVWP0rUqvriOxLH2DNn3o6cu5CQj/bANVvCM5dU5zlgcrv/OTla7W7+Y0V8fCn0S9hryFcf3MtkRsvZollbdJHqeBzaySiOFtjmtLVr4GN4LIqaJs2UODAh8rZ7h0BA1+Bq9lbQ2wW0EwPGjZnV+srLR6R2gKjAqZhLxN7UGtZOUzcFfNYmCE3AesCa+IeGvdjr45owhGjabQK1EdyqOGmqvH6ntrOhsgryISLN5Ru3TfpeEBmPe8A5e+CBGMpYitqVj32WJwFQhHqvBm1TQ2BGlVhClnVUTOmhFnvPrG0BiVjzmXeTTNvXhr1IHXYuYTYYSPEqe1z6w2POB7znKlCfX76sYzATm9q8oblDObyAVyXY2qxb9FKrGEeiWF05shaOImxo+syGlZeQFAe7C291pMB0HhjCQUd/qsFDceyOneD3rUSouzUsQGKu8wDhTrMuzDHeqz5F/b8X+eysIvu2QraJzROmh+acKqqzKXxVkNDD4u68IrlDjUsaQtzeqrUN14kMWO3j68YT+hMQFAYeetbibxjYiDRhH4eZ7PpFqXjikwO6KN0hIKzE6k0/kqU7nB/YEVB70Uh3l34FCOB+/tTeLhYCSpbASO6OZ5ElHlfFbOJ254EMfnHKlOBR0i06BeiCmPoyfJdng5TuNN+FLKJJK5rGNd1TQDR6HkMzp/rE7nWgeSVI/MMVTqmJuxyVeBaMIqcqR8r/r3iCRLflJolqY6R3GU5giYfKAheBA0OG/d0Du271/zIKRHqBkTnxSGkmFKh6AsqWsGQke3sNIyv2eVX3/JkCXPCsuuOJ0mpfhUjAk7WuSBVo7ykkv8MD4uKv3upF8cEO+cV7Yfi3Ml18TXFT0IhUtB+Cc5D2JC4eUo6jiZdfBixBQSCBwWUbFEHOLbe9uSMDXXRBe8QaqDiNcIneNY2cxD45KW/DKX66WeXvZaB6DwyrzKN4oPuYYACqklUS2Rt9YVIVrKedBFnyqBdKu/FrO6OMDhidMPGuB+s8Sg8aeFqVZgR6T01DCFDF+3la0MQtDM/5KYrdl8TnVL2L/4SvBt0up+WIjtXEwyXoVdRA+Ce7up2sGDNJJ1N4PhSXewpbGv0L4mE6VGYvJZP84SI7xJBEQXnMEY8z88ksRJFYAavrRiudKmNXWWakq7nd8vIbj618yamIGNDWGOhKIHwSkSF/L25yYPXZnR1Sp0N9cWIVUMbWIxJBVl+uWFNYqS6H4EJTONQSC4B3l3RqLMQK+aahigufRmaKqX6Pm+IikAravv24Ioe46Y9hqLuUO7xd9rRrp4sPoz1JPSygolJ2m8IrHSZ9j5TCV8k3MnePBf8Xpq+pVPt20G2i6ub3io1GK/eRCmypwWKUxbtNJnJNjMlTgmnM9aDEcXD+hepWBcfPdNcJ9l00oy31tN1VC4yzojQt64H+eezFBlnhi3tiA+5MxFfxAHFF4NTgbYtmVrhTWxCCB6EEBrXeAR0MmDc/fV34gp1EXWEi0rUUutpJchhiCFPwTf1+0ucQwbHkpDvWAcppCNJ6rCWS8PsvS7HAkUAxux5O+0dW6sivHJjYe72ZQZFr0lmbWTxNI71n+QZC+GRkd82AW3z/mveNg0oVThC7LyUA5KLw9W+OiDICBIv5j2Iu3egNKV69RLd4sKnqEJE30jxo2ySIT1HwAR1FKIgPO+FW6ybCbHAxPSFvLA2ofy+frsQ19+uo1xYab41xHroZzPWs7KLh6Adi/b/roUH28hUdNCkN+WGokh8NUHS181gr66wdXZObTsg+AvSRJxNwhxWRf2tuhCTgRx4GKRxIYFHK5/5pZfMnZ3LPVqJwa8M1E/ADFvO2ekRjSB1NXnk+l3pGPbU1SufXW/uabwl5j2m+pjyZM3j9j/6w0yAixenx/4OQJQW42M3DRNXZf7XlN/ME/99eTVmxh/7UUXTTK1mSHh0ywUZ8j3Ja36G4W9PitdGwAmr5e1nqEKRoNux1cSZ8pRxE7i2wrpw+7eABZMXZToSn6ez5LNYhDn4jJ9T5PwNBVmpiRryuhiVUxQrZcEcsYptXtrUjKr1ABY9NG9xmsxqffD5pf23ENxeNR122BJdlyQMxI9VF5t9WvQXVNpN7ZqGCrin2Zih+LX96CxSnSXbsmTsVNTk5TpZrqQLZha0vrFFav+Ak5lHvj80uP51kcqXeVzYyBpe3vjn01/sHmo5EEVtiYFAg8zW6YswiUuU96mhcEyTjRZETapTZemiIp/dSF8v1bgiD0BDNJecajzrY2ZrvLpzGQoSe6sP8iL5ALmtCVN8A0D/tnkFTERJQ/oPH5rLV4ARBeM8lYPZTdYz+LpcTf0z+m+7JYV3aViAiO6OwaBmcT+FjEcX+MrdLmYX20w7E0NAVDWH974xlO2PF1OqI56nDjFZZjElAYgFM9ix2pAmRcaObpuiGlpevWyCsYXRUfl+lQTqscD/wvrqKckensMA2iSq9bjo2JY4j0pdhpfCaYNS+TY6b2F/csmKnFIhXocE7ldw+WTVL3d7S0uMDmA0i6K0eeCwTnXxJ6rzlvixqWfBHO6qUjuJ3txFFwdh/duVkRLUh7o2YH7UDqyrq7w3Y9lBNZN+qA/eKjK0UOhPs0IBDBKTTWSFrj1O4vrXiduDK61QJnFZOCbgDy6oLvggXdw5ZhqQkezAOo7C+0tvVhnhLy1CVqVnk5nsdqTrNhgUMWuYnm6wPFmIa4GaSDJygg5tNXmcJ3fxb+D7fAIcC2QpGMtwxWhBeDD2cuCh56CZINC0CXVB+6R6Tqgh4PREgMkKIKqqCjJ7Vborytf+5d2kv6lVq6vMlQ7sdVAmOJnm9H4qskeRXanlSs3JXWzLhQ8SIqdAmjd/a7pL4fo8VzlS8mu0PtzqdQ27IipL72J0iqsYvK7bL2X6W+9ZneE/lahKihdTVKBy2bzKGjvrW21McG8XpDiQBu41TvKrjR8HU158h9XiGJxvNWOf4f0jfrEwagqxZPGkkP2Lky/N6p+dc1XdYWR68l/9Pl0L1QmuYkbbuYMhP4lPpiVoVp/cmeqp9UjP97K5500sXu4zh2RpVQx9eXnzKsauNyuafd7s67WNb+yXrZUkzjFJSX/Gt19PhSuzlWIPB2iBg7nJE50oXNfRFA9v9gv1cJVKd+xXsyDUa3AR6/rm1ejy35s0nMeiXll7tC0TvPOm3tbD1Qv4lhN2QkveAej7pjxjlnNCJdnzVspIL5fbGI/0EZfryXU3nrszi2UfLDEOSnXgPBpkKZsIFVMh+5xgZdq7ifMeiBBNJn1cbUBGjPr44TSeU87QV+fDzVRXKMy5yXzCcKJfdfPPDeLysxdt3cd13wD9Ih5qhaKCsLTtBWJi0NLN7djVIB9jZjcpgtRXB/XWi9aE5Gq9WALqaV9d5eTrEmrwWtx+7ZscVGjwEPvEuEC3pBd4qy+dSlFr9EYDxAxmVZ35auKM8all9ToZl1dR0a9eIelQRqCsAt36/XTx+uXHN5z9OU9tBRdzekVzrBectTx5DwP+12veVifuS01NVNu1j026wPguNcHWw9wdTXgk8IRM2skboG01Z4Kw/Q6PZJGyTgd4Q5DhF1fkiA64IKr11Po6Hda15ifi3wyRrQPzjHpomK0hUK5BCDjzF3vuX7E7dRvKd3TJdzeNn7g7WKrHYqceDIDuThYRm0HDszq6c6o89yIDJ5eJ+3Kd0yFTJN5C2/dzhIZjnowNEDG/YH//rL9jTlSCLQVf8Ydmxe6m52uS9UjsGw09eezdJS6brLIFVtyfAvAylliyFajhWI3joOWtJ+mrf7VeNbCXFa7AapTy82tpZzqnB7nPkG3+5i3TPwkxqaG2ujtRtB7QFdzYOb/kvMkCG59o/I/gAl12zkN/cNmM9jmF8V2sHTjmPo1NbqHT3F/DK2u9CewHDTdJOm+PNV45QXu3M9svS1gqP38wq4mLUjGBSDk1xMoUG7anPQv3Wb2XyKNFZnEZu/I/zUUo6talmp82nHuQLOYrYMw+uSD8ACByqY2MKuB05QcwJ1UzX7ZJG3h8uYxepvoeTLTe0GQeWzig/TUxGNqdjc0ZffnI07eePqjbYSfx8U9CkAQPJ3D2+iFw0YYHtmfr0BCGtNp4C3DXDp4A8/9Ku+C0ON4jxsm/CwcMGZMH9qv8qUJYUqo0A+Zz/apf4kw/DwN/U8BkPKo8F37SOQgZk7QALg/HmphzogEUHE+aq8kDGZxuZ0xpP0rf36z4B+Acj9jbCnH6dYNWpFfexddxdAeqC6zIsF6aIZ+XPAk0u293fP4ubs3RR77i2QUhMJMnyze2L3EiD597+ED7f3uCbKmi/B55sB7sN6fh62I4gP73dPbLAibQyo8bX25dSfPI1Aegpf6b1ygqYLFxybyPkbtpAMxMdht5+HzHIg+rPfpYKhgLiQ0UPzxc9uDHHPpH0BMCKPddjMK9xPvKRwM6B6ys0PhwWhY5YtyBvyfJzWJTChV8kZHJKLnZQ3zrf/VJ1Z9Pbb59LI8AQylOZf/fV4WRc/5ceUGxIb5PEFONY0/fH4cRbB9nqf4UQAVbsNPYYFiMn6eL/oRAITGH7fOMnjn53m77wXd5v0PuJaz4/P86ccBTPv4vq3nHkfg60+heAgE63/sPHaKVSEUT5t9B8Cyj7M/HlrtD5q8Ov8EBTB17fC5trkTI197VkllACbU/M8JFh5EugXwqaBaKEgA20d3bv9MKvzoeaDcFYBYKPK/gIQKwSEz0K+nAhBkZIc/6R49gHB+UeAnt/38JBATKpd5+LUkVPDcbaainvUX/yqAhsxs6/4l7+gRrILN8ISsX8QF3enjNNwIx3J/PbxgMY3wb+AC0Aal6SL4vvV6b3QYniD6nMM5vyXoYZqn4WH0/WvDXriJl0isDf54AE3FaBlvflB9fr13x8NIh+Y/QgbQTKhHw7E7+b66qBNemPg7xfnhZJQUKDs/2f8cMRCxKsgoJMOBquQc3m8OQAwVOoUUJOE/0pmynswG8ZvhQOtnsFEwYEHHWMaD2U9URP14XYfJIT4SB6NvSwcVAYQdcowPSbh+ZJXCT8Vq7aXzQ54hG0NL/Tbt+4UVsBC2UZYf5ml5tPjvwOp1kibnQb7U6LI066sWt5TzH+q2Hu38RZJOXn8NATxWr6E7P293ES4IgehvmHNQjn41/Jf4MJ+Nnt3TDLzATTaD+BIhu6TEMo3OHrkPDD0xCs0Dse7Y1mkXHzZzfkH2EzxWkyCdzTfj/JJFBl1V69B10HRzIEst96sklKASzEiXKD7RNMMwVau4GkJMx734vhFll3y8mSfu6BtlR38YaCP1KHVnSZJsDgN/G+fD6eW4XGbZ6RRFJQtRdDpl2XJ5vEyHebz1B4dNcfXMTUdBtUr9u+M/8foJWBy5K9gAAAAASUVORK5CYII='

const navigation = [
    { name: "Dashboard", to: "/dashboard", current: false, role: "admin,staff" },
    { name: "Painters", to: "/customers", current: false, role: "admin,staff" },
    // { name: "Dealers", to: "/dealers", current: false, role: "admin"},
    { name: "Products", to: "/products", current: false, role: "admin" },
    { name: "Events", to: "/events", current: false, role: "admin,staff" },
    { name: "Codes", to: "/codes", current: false, role: "admin" },
    // { name: "Sales", to: "/sales", current: false, role: "admin,staff" },
    { name: "Out Messages", to: "/messages/sent", current: false, role: "admin,staff" },
    { name: "Payments", to: "/payments", current: false, role: "admin,accounts" },
    { name: "Users", to: "/users", current: false, role: "admin" },

]

function signOut() {
    store.logout();
}
function checkRole(role) {
    var userRole = store.roles
    if (role.includes(userRole)) {
        return true
    }
    return false
}
</script>
<style></style>
